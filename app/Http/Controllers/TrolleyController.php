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
        $jenisTrolley = $request->jenis_trolley;

        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        $listStation = MasterData::where('user_id', auth()->id())
            ->where('car_brand', $brand)
            ->whereNotNull('adjust_working_station')
            ->select('adjust_working_station')
            ->distinct()
            ->orderBy('adjust_working_station', 'asc')
            ->get();

        $trolleyQuery = MasterData::where('user_id', auth()->id())
            ->where('car_brand', $brand)
            ->whereNotNull('nomor_trolley')
            ->where('nomor_trolley', '!=', '');

        if ($station) {
            $trolleyQuery->where('adjust_working_station', $station);
        }

        if ($jenisTrolley) {
            if ($jenisTrolley === 'SP') {
                $trolleyQuery->where(function ($q) {
                    $q->where('nomor_trolley', 'LIKE', '%SP%')
                      ->orWhere('nomor_trolley', 'LIKE', '%SR%');
                });
            } else {
                $trolleyQuery->where('nomor_trolley', 'LIKE', '%' . $jenisTrolley . '%');
            }
        }

        $listTrolley = $trolleyQuery->select('nomor_trolley', DB::raw('count(*) as total_item'))
            ->groupBy('nomor_trolley')
            ->orderBy('nomor_trolley', 'asc')
            ->get();

        $dataTrolley = collect();
        
        if ($station || $trolley || $jenisTrolley) { 
            $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);
            
            if ($station) {
                $query->where('adjust_working_station', $station);
            }
            if ($trolley) {
                $query->where('nomor_trolley', $trolley);
            }
            
            if ($jenisTrolley) {
                if ($jenisTrolley === 'SP') {
                    $query->where(function ($q) {
                        $q->where('nomor_trolley', 'LIKE', '%SP%')
                          ->orWhere('nomor_trolley', 'LIKE', '%SR%');
                    });
                } else {
                    $query->where('nomor_trolley', 'LIKE', '%' . $jenisTrolley . '%');
                }
            }
            
            $query->orderBy('adjust_working_station', 'asc')->orderBy('nomor_trolley', 'asc');

            $dataTrolley = $query->get();
        }

        return view('trolley.index', compact('listStation', 'listTrolley', 'dataTrolley', 'station', 'trolley', 'brand', 'dynamicHeaders', 'brands', 'jenisTrolley'));
    }

    public function getTrolleys(Request $request)
    {
        $brand = $request->brand ?? 'ORA';
        $station = $request->station;
        $jenisTrolley = $request->jenis_trolley;

        $query = MasterData::where('user_id', auth()->id())
                          ->where('car_brand', $brand)
                          ->select('nomor_trolley', DB::raw('count(*) as total_item'))
                          ->whereNotNull('nomor_trolley')
                          ->where('nomor_trolley', '!=', '');

        if ($station) {
            $query->where('adjust_working_station', $station);
        }
        
        if ($jenisTrolley) {
            if ($jenisTrolley === 'SP') {
                $query->where(function ($q) {
                    $q->where('nomor_trolley', 'LIKE', '%SP%')
                      ->orWhere('nomor_trolley', 'LIKE', '%SR%');
                });
            } else {
                $query->where('nomor_trolley', 'LIKE', '%' . $jenisTrolley . '%');
            }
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
        $jenisTrolley = $request->jenis_trolley;
        $brand   = $request->query('brand', 'ORA'); 

        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);
        
        if ($station) {
            $query->where('adjust_working_station', $station);
        }
        
        if ($trolley) {
            $query->where('nomor_trolley', $trolley);
            $safeTrolley = str_replace(['/', '\\'], '-', $trolley);
            $namaFile = 'Trolley_' . $brand . '_' . $safeTrolley . '.xls';
        } else {
            if ($jenisTrolley) {
                if ($jenisTrolley === 'SP') {
                    $query->where(function ($q) {
                        $q->where('nomor_trolley', 'LIKE', '%SP%')
                          ->orWhere('nomor_trolley', 'LIKE', '%SR%');
                    });
                } else {
                    $query->where('nomor_trolley', 'LIKE', '%' . $jenisTrolley . '%');
                }
            }

            $namaStation = $station ? $station : 'All_Station';
            $safeStation = str_replace(['/', '\\'], '-', $namaStation);
            $jenisStr = $jenisTrolley ? '_' . $jenisTrolley : '';
            $namaFile = 'All_Trolley_' . $brand . '_' . $safeStation . $jenisStr . '.xls';
        }

        $dataTrolley = $query->orderBy('adjust_working_station', 'asc')->orderBy('nomor_trolley', 'asc')->get()->groupBy('nomor_trolley');
        
        return response(view('trolley.export_excel', compact('dataTrolley', 'brand', 'station', 'dynamicHeaders', 'jenisTrolley')))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $namaFile . '"');
    }

    public function exportPdf(Request $request)
    {
        $station = $request->station;
        $trolley = $request->nomor_trolley; 
        $jenisTrolley = $request->jenis_trolley;
        $brand   = $request->query('brand', 'ORA'); 
        
        $dynamicHeaders = CarVariant::where('brand', $brand)->orderBy('id', 'asc')->get();

        $query = MasterData::where('user_id', auth()->id())->where('car_brand', $brand);

        if ($station) {
            $query->where('adjust_working_station', $station);
        }

        if ($trolley) {
            $query->where('nomor_trolley', $trolley);
            $safeTrolley = str_replace(['/', '\\'], '-', $trolley);
            $namaFile = 'Trolley_' . $brand . '_' . $safeTrolley . '.pdf';
        } else {
            if ($jenisTrolley) {
                if ($jenisTrolley === 'SP') {
                    $query->where(function ($q) {
                        $q->where('nomor_trolley', 'LIKE', '%SP%')
                          ->orWhere('nomor_trolley', 'LIKE', '%SR%');
                    });
                } else {
                    $query->where('nomor_trolley', 'LIKE', '%' . $jenisTrolley . '%');
                }
            }

            $namaStation = $station ? $station : 'All_Station';
            $safeStation = str_replace(['/', '\\'], '-', $namaStation);
            $jenisStr = $jenisTrolley ? '_' . $jenisTrolley : '';
            $namaFile = 'All_Trolley_' . $brand . '_' . $safeStation . $jenisStr . '.pdf';
        }

        $dataTrolley = $query->orderBy('adjust_working_station', 'asc')->orderBy('nomor_trolley', 'asc')->get()->groupBy('nomor_trolley');

        $pdf = Pdf::loadView('trolley.export_pdf', compact('dataTrolley', 'station', 'trolley', 'brand', 'dynamicHeaders', 'jenisTrolley'))
                  ->setPaper('a4', 'portrait');
        
        return $pdf->download($namaFile);
    }
}