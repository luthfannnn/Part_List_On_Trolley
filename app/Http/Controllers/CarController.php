<?php

namespace App\Http\Controllers;

use App\Models\MasterData; 
use App\Models\CarVariant; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel; 

class CarController extends Controller
{
    // =========================================================
    // TAMPILAN HALAMAN UTAMA & TABEL
    // =========================================================
    public function index(Request $request)
    {
        // Asumsi: CarBrand itu data global (bisa dilihat semua user)
        $brands = \App\Models\CarBrand::orderBy('id', 'asc')->get();
        
        $activeBrand = $request->query('brand');
        if (!$activeBrand) {
            $activeBrand = $brands->count() > 0 ? $brands->first()->name : 'ORA';
        }

        $search = $request->query('search');
        
        // <-- TAMBAHAN: Filter berdasarkan user yang login -->
        $query = MasterData::query()
                    ->where('user_id', auth()->id()) 
                    ->where('car_brand', $activeBrand);

        $dynamicHeaders = CarVariant::where('brand', $activeBrand)->orderBy('id', 'asc')->get();

        // <-- TAMBAHAN: Filter berdasarkan user yang login -->
        $stations = MasterData::where('user_id', auth()->id())
                             ->where('car_brand', $activeBrand)
                             ->select('adjust_working_station')
                             ->whereNotNull('adjust_working_station')
                             ->where('adjust_working_station', '!=', '')
                             ->distinct()
                             ->orderBy('adjust_working_station')
                             ->pluck('adjust_working_station');

        // <-- TAMBAHAN: Filter berdasarkan user yang login -->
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
    
    // =========================================================
    // FUNGSI UNTUK DOWNLOAD TEMPLATE CSV DINAMIS
    // =========================================================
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
            'packaging_type', 'box_qty'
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
    
    // =========================================================
    // FUNGSI UNTUK IMPORT EXCEL/CSV DENGAN AUTO-DETECT DELIMITER
    // =========================================================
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

            // NANTI KITA JUGA HARUS UPDATE FILE INI YA
            Excel::import(new \App\Imports\CarImport($request->car_brand, $delimiter), $file);
            
            return redirect()->route('data-master.index', ['brand' => $request->car_brand])
                             ->with('success', 'Data Master ' . $request->car_brand . ' berhasil diimport!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // =========================================================
    // FUNGSI UNTUK HAPUS SEMUA DATA BERDASARKAN BRAND
    // =========================================================
    public function destroyAll(Request $request)
    {
        $brand = $request->input('brand', 'ORA');
        // <-- TAMBAHAN: Hanya hapus data punya dia sendiri -->
        MasterData::where('user_id', auth()->id())->where('car_brand', $brand)->delete();
        
        return redirect()->route('data-master.index', ['brand' => $brand])
                         ->with('success', 'Semua data Master ' . $brand . ' berhasil dikosongkan!');
    }

    // =========================================================
    // FUNGSI UNTUK HAPUS 1 DATA
    // =========================================================
    public function destroy($id)
    {
        // <-- TAMBAHAN: Pastikan id ini milik user yang lagi login -->
        $item = MasterData::where('user_id', auth()->id())->findOrFail($id);
        $brand = $item->car_brand;
        $item->delete();
        
        return redirect()->route('data-master.index', ['brand' => $brand])->with('success', 'Data berhasil dihapus!');
    }

    // =========================================================
    // FUNGSI AJAX UNTUK DROPDOWN
    // =========================================================
    public function getTrolleys(Request $request)
    {
        $brand = $request->brand ?? 'ORA';
        $station = $request->station;

        // <-- TAMBAHAN: Filter berdasarkan user -->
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
        
        // <-- TAMBAHAN: Filter berdasarkan user -->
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

    // =========================================================
    // FUNGSI UNTUK MENAMPILKAN HALAMAN TAMBAH DATA (CREATE)
    // =========================================================
    public function create(Request $request)
    {
        $activeBrand = $request->query('brand', 'ORA'); 
        $dynamicHeaders = CarVariant::where('brand', $activeBrand)->orderBy('id', 'asc')->get();

        // <-- TAMBAHAN: Hanya ambil station & trolley dari datanya sendiri -->
        $adjustStations = MasterData::where('user_id', auth()->id())->whereNotNull('adjust_working_station')->distinct()->pluck('adjust_working_station');
        $nomorTrolleys = MasterData::where('user_id', auth()->id())->whereNotNull('nomor_trolley')->distinct()->pluck('nomor_trolley');

        return view('data-master.create', compact('activeBrand', 'dynamicHeaders', 'adjustStations', 'nomorTrolleys'));
    }

    // =========================================================
    // FUNGSI UNTUK MENYIMPAN DATA BARU (STORE)
    // =========================================================
    public function store(Request $request)
    {
        $request->validate([
            'car_brand' => 'required',
            'part_number' => 'required'
        ]);

        $brand = $request->car_brand;
        $dynamicHeaders = CarVariant::where('brand', $brand)->pluck('variant_name')->toArray();

        $modelUsages = [];
        foreach ($dynamicHeaders as $headerName) {
            $val = $request->input($headerName, '-');
            $modelUsages[$headerName] = (is_numeric($val)) ? (int)$val : ($val === '' ? '-' : $val);
        }

        $dataToStore = $request->except(array_merge($dynamicHeaders, ['_token']));
        $dataToStore['model_usages'] = $modelUsages;
        
        // <-- TAMBAHAN PALING PENTING: Masukkan KTP User! -->
        $dataToStore['user_id'] = auth()->id();

        MasterData::create($dataToStore);
        
        return redirect()->route('data-master.index', ['brand' => $brand])->with('success', 'Data baru berhasil ditambahkan!');
    }

    // =========================================================
    // FUNGSI UNTUK MENAMPILKAN HALAMAN EDIT
    // =========================================================
    public function edit($id)
    {
        // <-- TAMBAHAN: Pastikan dia hanya bisa edit datanya sendiri -->
        $item = MasterData::where('user_id', auth()->id())->findOrFail($id);
        $activeBrand = $item->car_brand; 
        
        $dynamicHeaders = CarVariant::where('brand', $activeBrand)->orderBy('id', 'asc')->get();

        return view('data-master.edit', compact('item', 'activeBrand', 'dynamicHeaders'));
    }

    // =========================================================
    // FUNGSI UNTUK MENYIMPAN PERUBAHAN (UPDATE)
    // =========================================================
    public function update(Request $request, $id)
    {
        $request->validate(['part_number' => 'required']);

        // <-- TAMBAHAN: Pastikan dia hanya bisa update datanya sendiri -->
        $item = MasterData::where('user_id', auth()->id())->findOrFail($id);
        $brand = $item->car_brand;

        $dynamicHeaders = CarVariant::where('brand', $brand)->pluck('variant_name')->toArray();

        $modelUsages = [];
        foreach ($dynamicHeaders as $headerName) {
            $val = $request->input($headerName, '-');
            $modelUsages[$headerName] = (is_numeric($val)) ? (int)$val : ($val === '' ? '-' : $val);
        }

        $dataToUpdate = $request->except(array_merge($dynamicHeaders, ['_token', '_method']));
        $dataToUpdate['model_usages'] = $modelUsages;

        $item->update($dataToUpdate);
        
        return redirect()->route('data-master.index', ['brand' => $brand])->with('success', 'Data berhasil diperbarui!');
    }
}