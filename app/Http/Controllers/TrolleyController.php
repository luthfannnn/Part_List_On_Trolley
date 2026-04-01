<?php

namespace App\Http\Controllers;

use App\Models\MasterData; 
use App\Models\CarVariant; 
use App\Models\CarBrand;   
use Illuminate\Http\Request; 
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Support\Facades\DB; 

class TrolleyController extends Controller
{
    public function index(Request $request)
    {
        $brands = CarBrand::orderBy('id', 'asc')->get();
        
        $brand = $request->query('brand');
        if (!$brand) {
            $brand = $brands->count() > 0 ? $brands->first()->name : 'ORA';
        }

        $station = $request->station;
        $trolley = $request->nomor_trolley;

        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        // <-- TAMBAHAN: Filter User -->
        $listStation = MasterData::where('user_id', auth()->id())
            ->where('car_brand', $brand)
            ->whereNotNull('adjust_working_station')
            ->select('adjust_working_station')
            ->distinct()
            ->orderBy('adjust_working_station', 'asc')
            ->get();

        // <-- TAMBAHAN: Filter User -->
        $trolleyQuery = MasterData::where('user_id', auth()->id())
            ->where('car_brand', $brand)
            ->whereNotNull('nomor_trolley')
            ->where('nomor_trolley', '!=', '');

        if ($station) {
            $trolleyQuery->where('adjust_working_station', $station);
        }

        $listTrolley = $trolleyQuery->select('nomor_trolley', DB::raw('count(*) as total_item'))
            ->groupBy('nomor_trolley')
            ->orderBy('nomor_trolley', 'asc')
            ->get();

        $dataTrolley = collect();
        
        if ($station || $trolley) { 
            // <-- TAMBAHAN: Filter User -->
            $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);
            
            if ($station) {
                $query->where('adjust_working_station', $station);
            }
            if ($trolley) {
                $query->where('nomor_trolley', $trolley);
            }
            
            $dataTrolley = $query->get();
        }

        return view('trolley.index', compact('listStation', 'listTrolley', 'dataTrolley', 'station', 'trolley', 'brand', 'dynamicHeaders', 'brands'));
    }

    public function getTrolleys(Request $request)
    {
        $brand = $request->brand ?? 'ORA';
        $station = $request->station;

        // <-- TAMBAHAN: Filter User -->
        $query = MasterData::where('user_id', auth()->id())
                          ->where('car_brand', $brand)
                          ->select('nomor_trolley', DB::raw('count(*) as total_item'))
                          ->whereNotNull('nomor_trolley')
                          ->where('nomor_trolley', '!=', '');

        if ($station) {
            $query->where('adjust_working_station', $station);
        }

        $trolleys = $query->groupBy('nomor_trolley')
                          ->orderBy('nomor_trolley', 'asc')
                          ->get();

        return response()->json($trolleys);
    }   

    public function exportExcel(Request $request)
    {
        $station = $request->station;
        $trolley = $request->nomor_trolley;
        $brand   = $request->query('brand', 'ORA'); 

        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        // <-- TAMBAHAN: Filter User -->
        $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);
        
        if ($station) {
            $query->where('adjust_working_station', $station);
        }
        
        if ($trolley) {
            $query->where('nomor_trolley', $trolley);
            // Ganti '/' dan '\' dengan '-' khusus untuk nama file
            $safeTrolley = str_replace(['/', '\\'], '-', $trolley);
            $namaFile = 'Trolley_' . $brand . '_' . $safeTrolley . '.xls';
        } else {
            $namaStation = $station ? $station : 'All_Station';
            // Ganti '/' dan '\' dengan '-' khusus untuk nama file
            $safeStation = str_replace(['/', '\\'], '-', $namaStation);
            $namaFile = 'All_Trolley_' . $brand . '_' . $safeStation . '.xls';
        }

        $dataTrolley = $query->orderBy('nomor_trolley', 'asc')->get()->groupBy('nomor_trolley');
        
        return response(view('trolley.export_excel', compact('dataTrolley', 'brand', 'station', 'dynamicHeaders')))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $namaFile . '"');
    }

    public function exportPdf(Request $request)
    {
        $station = $request->station;
        $trolley = $request->nomor_trolley; 
        $brand   = $request->query('brand', 'ORA'); 
        
        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        // <-- TAMBAHAN: Filter User -->
        $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);

        if ($station) {
            $query->where('adjust_working_station', $station);
        }

        if ($trolley) {
            $query->where('nomor_trolley', $trolley);
            // Ganti '/' dan '\' dengan '-' khusus untuk nama file
            $safeTrolley = str_replace(['/', '\\'], '-', $trolley);
            $namaFile = 'Trolley_' . $brand . '_' . $safeTrolley . '.pdf';
        } else {
            $namaStation = $station ? $station : 'All_Station';
            // Ganti '/' dan '\' dengan '-' khusus untuk nama file
            $safeStation = str_replace(['/', '\\'], '-', $namaStation);
            $namaFile = 'All_Trolley_' . $brand . '_' . $safeStation . '.pdf';
        }

        $dataTrolley = $query->orderBy('nomor_trolley', 'asc')->get()->groupBy('nomor_trolley');

        $pdf = Pdf::loadView('trolley.export_pdf', compact('dataTrolley', 'station', 'trolley', 'brand', 'dynamicHeaders'))
                  ->setPaper('a4', 'portrait');
        
        return $pdf->download($namaFile);
    }
}