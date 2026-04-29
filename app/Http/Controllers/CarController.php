<?php

namespace App\Http\Controllers;

use App\Models\MasterData; 
use App\Models\CarVariant; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ActivityLog;

class CarController extends Controller
{
    
    public function index(Request $request)
    {
        $brands = \App\Models\CarBrand::orderBy('id', 'asc')->get();
        
        $activeBrand = $request->query('brand');
        if (!$activeBrand) {
            $activeBrand = $brands->count() > 0 ? $brands->first()->name : 'ORA';
        }

        $search = $request->query('search');
        
        $query = MasterData::query()
                    ->where('user_id', auth()->id()) 
                    ->where('car_brand', $activeBrand);

        $dynamicHeaders = CarVariant::where('brand', $activeBrand)->orderBy('id', 'asc')->get();

        
        $stations = MasterData::where('user_id', auth()->id())
                             ->where('car_brand', $activeBrand)
                             ->select('adjust_working_station')
                             ->whereNotNull('adjust_working_station')
                             ->where('adjust_working_station', '!=', '')
                             ->distinct()
                             ->orderBy('adjust_working_station')
                             ->pluck('adjust_working_station');

        $trolleyQuery = MasterData::where('user_id', auth()->id())
                                 ->where('car_brand', $activeBrand)
                                 ->whereNotNull('nomor_trolley')
                                 ->where('nomor_trolley', '!=', '');

        if ($request->has('station') && $request->station != '') {
            $trolleyQuery->where('adjust_working_station', $request->station);
        }

        $listTrolley = $trolleyQuery->groupBy('nomor_trolley')
                                    ->selectRaw('nomor_trolley, count(*) as total_item')
                                    ->orderBy('nomor_trolley')
                                    ->get();

        if ($request->has('station') && $request->station != '') {
            $query->where('adjust_working_station', $request->station);
        }

        if ($request->has('nomor_trolley') && $request->nomor_trolley != '') {
            $query->where('nomor_trolley', $request->nomor_trolley);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('part_number', 'like', '%' . $search . '%')
                  ->orWhere('part_name', 'like', '%' . $search . '%');
            });
        }

        $query->orderBy('adjust_working_station', 'asc');
        $query->orderBy('nomor_trolley', 'asc');

        $dataMaster = $query->paginate(10)->withQueryString();

        return view('data-master.index', compact('dataMaster', 'stations', 'listTrolley', 'activeBrand', 'dynamicHeaders', 'brands'));
    }
    
    
    public function downloadTemplate(Request $request)
    {
        $brand = $request->query('brand', 'ORA');
        $dynamicHeaders = CarVariant::where('brand', $brand)->pluck('variant_name')->toArray();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Template_Master_Data_' . $brand . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $columnsStart = [
            'part_number', 'part_name_china', 'part_name', 'w', 'l', 'h', 'snp',
            'line_side_capacity', 'part_category', 'packaging', 'model', 'co_unq',
            'color_code', 'color_name', 'handling_method', 'supply_method', 'usage_qty'
        ];

        $columnsEnd = [
            'multi_usage_station', 'adjust_working_station', 'nomor_trolley', 'rack',
            'packaging_type', 'qty_in_trolley'
        ];

        $columns = array_merge($columnsStart, $dynamicHeaders, $columnsEnd);

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns, ';'); 
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    public function import(Request $request)
    {
        set_time_limit(0); 
        
        $request->validate([
            'file_excel' => 'required|mimes:csv,txt',
            'car_brand'  => 'required|string' 
        ], [
            'file_excel.mimes' => 'Format file ditolak! Pastikan Anda mengunggah file berformat .csv',
            'file_excel.required' => 'File CSV tidak boleh kosong!'
        ]);

        try {
            $file = $request->file('file_excel');
            
            $handle = fopen($file->getRealPath(), 'r');
            $firstLine = fgets($handle);
            fclose($handle);

            $delimiter = ',';
            if (strpos($firstLine, ';') !== false) {
                $delimiter = ';';
            }

            Excel::import(new \App\Imports\CarImport($request->car_brand, $delimiter), $file);
            
            return redirect()->route('data-master.index', ['brand' => $request->car_brand])
                             ->with('success', 'Data Master ' . $request->car_brand . ' berhasil diimport!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    
    public function destroyAll(Request $request)
{
    $brand = $request->input('brand', 'ORA');
    $userId = auth()->id();

    $masterDataIds = MasterData::withTrashed()
                               ->where('user_id', $userId)
                               ->where('car_brand', $brand)
                               ->pluck('id');

    if ($masterDataIds->isNotEmpty()) {
        ActivityLog::whereIn('master_data_id', $masterDataIds)->forceDelete();
    }

    MasterData::withTrashed()
              ->where('user_id', $userId)
              ->where('car_brand', $brand)
              ->forceDelete(); 
    

    return redirect()->route('data-master.index', ['brand' => $brand])
                     ->with('success', 'Semua data Master ' . $brand . ' berhasil dikosongkan!');
}

    public function destroy($id)
    {
        $item = MasterData::where('user_id', auth()->id())->findOrFail($id);
        $brand = $item->car_brand;

        ActivityLog::create([
            'user_id' => auth()->id(),
            'master_data_id' => $item->id,
            'field' => 'deleted',             
            'old_value' => $item->part_name,  
            'new_value' => '-'
        ]);

        $item->delete();
        
        return redirect()->route('data-master.index', ['brand' => $brand])->with('success', 'Data berhasil dihapus!');
    }

    public function getTrolleys(Request $request)
    {
        $brand = $request->brand ?? 'ORA';
        $station = $request->station;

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

    public function getStationsByBrand(Request $request)
    {
        $brand = $request->brand;
        
        $stations = MasterData::where('user_id', auth()->id())
                            ->where('car_brand', $brand)
                            ->select('adjust_working_station')
                            ->whereNotNull('adjust_working_station')
                            ->where('adjust_working_station', '!=', '')
                            ->distinct()
                            ->orderBy('adjust_working_station')
                            ->pluck('adjust_working_station');

        return response()->json($stations);
    }

    public function create(Request $request)
    {
        $activeBrand = $request->query('brand', 'ORA'); 
        $dynamicHeaders = CarVariant::where('brand', $activeBrand)->orderBy('id', 'asc')->get();

        $adjustStations = MasterData::where('user_id', auth()->id())
                            ->where('car_brand', $activeBrand) 
                            ->whereNotNull('adjust_working_station')
                            ->distinct()
                            ->pluck('adjust_working_station');

        $nomorTrolleys = MasterData::where('user_id', auth()->id())
                            ->where('car_brand', $activeBrand) 
                            ->whereNotNull('nomor_trolley')
                            ->distinct()
                            ->pluck('nomor_trolley');

        return view('data-master.create', compact('activeBrand', 'dynamicHeaders', 'adjustStations', 'nomorTrolleys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_brand' => 'required',
            'part_number' => 'required'
        ]);

        $brand = $request->car_brand;
        $dynamicHeaders = CarVariant::where('brand', $brand)->pluck('variant_name')->toArray();

        $inputModels = $request->input('dynamic_models', []);

        $modelUsages = [];
        foreach ($dynamicHeaders as $headerName) {
            $val = isset($inputModels[$headerName]) ? $inputModels[$headerName] : '-';
            $modelUsages[$headerName] = (is_numeric($val)) ? (int)$val : ($val === '' ? '-' : $val);
        }

        $dataToStore = $request->except(['_token', 'dynamic_models']);
        $dataToStore['model_usages'] = $modelUsages;
        
        $dataToStore['user_id'] = auth()->id();

        $newItem = MasterData::create($dataToStore);
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'master_data_id' => $newItem->id, 
            'field' => 'created',             
            'old_value' => '-',
            'new_value' => 'New Part Added'
        ]);
        
        return redirect()->route('data-master.index', ['brand' => $brand])->with('success', 'Data baru berhasil ditambahkan!');
    }

    public function edit($id)
{
    $item = MasterData::where('user_id', auth()->id())->findOrFail($id);
    $activeBrand = $item->car_brand; 
    
    $dynamicHeaders = CarVariant::where('brand', $activeBrand)
                        ->orderBy('id', 'asc')
                        ->get();

    $stations = MasterData::where('user_id', auth()->id())
                    ->where('car_brand', $activeBrand)
                    ->whereNotNull('adjust_working_station')
                    ->where('adjust_working_station', '!=', '')
                    ->distinct()
                    ->orderBy('adjust_working_station')
                    ->pluck('adjust_working_station');

    $listTrolley = MasterData::where('user_id', auth()->id())
                    ->where('car_brand', $activeBrand)
                    ->whereNotNull('nomor_trolley')
                    ->where('nomor_trolley', '!=', '')
                    ->distinct()
                    ->orderBy('nomor_trolley')
                    ->get();

    return view('data-master.edit', compact(
        'item',
        'activeBrand',
        'dynamicHeaders',
        'stations',
        'listTrolley'
    ));
}

public function update(Request $request, $id)
{
    $item = MasterData::where('user_id', auth()->id())->findOrFail($id);

    $oldData = $item->getOriginal();

    $dataToUpdate = $request->except(['_token', '_method', 'dynamic_models']);

    foreach ($dataToUpdate as $field => $newValue) {
        if (in_array($field, ['_method'])) continue;

        $oldValue = $oldData[$field] ?? null;

        if ((string)$oldValue !== (string)$newValue) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'master_data_id' => $item->id,
                'field' => $field,
                'old_value' => $oldValue,
                'new_value' => $newValue,
            ]);
        }
    }

    $inputModels = $request->input('dynamic_models', []);
    $oldModels = $item->model_usages ?? [];

    foreach ($inputModels as $key => $val) {
        $oldVal = $oldModels[$key] ?? null;

        if ((string)$oldVal !== (string)$val) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'master_data_id' => $item->id,
                'field' => 'model_' . $key,
                'old_value' => $oldVal,
                'new_value' => $val,
            ]);
        }
    }

    $item->update($dataToUpdate);

    return redirect()->route('data-master.index', ['brand' => $item->car_brand])
        ->with('success', 'Data berhasil diperbarui!');
}
}