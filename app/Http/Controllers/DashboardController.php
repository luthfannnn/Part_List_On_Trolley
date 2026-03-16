<?php

namespace App\Http\Controllers;

use App\Models\MasterData;
use App\Models\CarBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $brands = CarBrand::orderBy('id', 'asc')->get();
        $activeBrand = $request->query('brand');

        // <-- TAMBAHAN: Filter utama berdasarkan User yang login -->
        $statsQuery = MasterData::where('user_id', auth()->id());
        
        if ($activeBrand) {
            $statsQuery->where('car_brand', $activeBrand);
        }

        $totalParts = (clone $statsQuery)->count();
        
        if ($activeBrand) {
            $totalTrolley = (clone $statsQuery)->whereNotNull('nomor_trolley')
                ->where('nomor_trolley', '!=', '')
                ->distinct()
                ->count('nomor_trolley');

            $totalStation = (clone $statsQuery)->whereNotNull('adjust_working_station')
                ->where('adjust_working_station', '!=', '')
                ->distinct()
                ->count('adjust_working_station');
        } else {
            // <-- TAMBAHAN: Pasang filter User di query langsung -->
            $totalTrolley = MasterData::where('user_id', auth()->id())
                ->whereNotNull('nomor_trolley')
                ->where('nomor_trolley', '!=', '')
                ->select('car_brand', 'nomor_trolley')
                ->distinct()
                ->get()
                ->count();

            // <-- TAMBAHAN: Pasang filter User di query langsung -->
            $totalStation = MasterData::where('user_id', auth()->id())
                ->whereNotNull('adjust_working_station')
                ->where('adjust_working_station', '!=', '')
                ->select('car_brand', 'adjust_working_station')
                ->distinct()
                ->get()
                ->count();
        }

        $unassignedParts = (clone $statsQuery)->where(function($q) {
            $q->whereNull('nomor_trolley')->orWhere('nomor_trolley', '');
        })->count();

        $activeBrandNames = $brands->pluck('name')->toArray();

        // <-- TAMBAHAN: Pasang filter User di query distribusi -->
        $brandDistribution = MasterData::where('user_id', auth()->id())
            ->whereIn('car_brand', $activeBrandNames)
            ->selectRaw('car_brand, count(*) as total')
            ->groupBy('car_brand')
            ->pluck('total', 'car_brand')
            ->toArray();

        $stationData = (clone $statsQuery)->selectRaw('adjust_working_station as station, count(*) as total')
            ->whereNotNull('adjust_working_station')
            ->where('adjust_working_station', '!=', '')
            ->groupBy('adjust_working_station')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        $topTrolleys = (clone $statsQuery)->selectRaw('nomor_trolley as trolley, count(*) as total')
            ->whereNotNull('nomor_trolley')
            ->where('nomor_trolley', '!=', '')
            ->groupBy('nomor_trolley')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        $packagingData = (clone $statsQuery)->selectRaw('packaging_type, count(*) as total')
            ->whereNotNull('packaging_type')
            ->where('packaging_type', '!=', '')
            ->groupBy('packaging_type')
            ->orderBy('total', 'desc')
            ->get();

        $recentActivities = (clone $statsQuery)
            ->withTrashed() 
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        $stationTrolleys = (clone $statsQuery)->select('adjust_working_station', 'nomor_trolley')
            ->whereNotNull('adjust_working_station')
            ->where('adjust_working_station', '!=', '')
            ->whereNotNull('nomor_trolley')
            ->where('nomor_trolley', '!=', '')
            ->distinct()
            ->orderBy('adjust_working_station', 'asc')
            ->get()
            ->groupBy(function($item) {
                return preg_replace('/\s+\d+$/', '', $item->adjust_working_station);
            })
            ->map(function($group) {
                return $group->groupBy('adjust_working_station');
            });

        return view('dashboard', compact(
            'brands', 'activeBrand', 'totalParts', 'totalTrolley', 'totalStation',
            'unassignedParts', 'brandDistribution', 'stationData', 'topTrolleys',
            'packagingData', 'recentActivities', 'stationTrolleys'
        ));
    }
}