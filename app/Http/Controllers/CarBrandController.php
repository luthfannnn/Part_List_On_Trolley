<?php

namespace App\Http\Controllers;

use App\Models\CarBrand;
use App\Models\MasterData; // <-- Wajib dipanggil
use App\Models\CarVariant; // <-- Wajib dipanggil
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Jangan lupa import ini

class CarBrandController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:50|unique:car_brands,name']);

        CarBrand::create([
            'name' => strtoupper(trim($request->name))
        ]);

        return back()->with('success', 'Brand Kendaraan baru berhasil ditambahkan!');
    }

    public function destroy($id)
{
    $brand = CarBrand::findOrFail($id);
    $brandName = $brand->name;

    DB::transaction(function () use ($brand, $brandName) {
        // 1. HAPUS OTOMATIS semua Part/Data Master
        MasterData::where('car_brand', $brandName)->delete();

        // 2. HAPUS OTOMATIS semua kolom varian
        CarVariant::where('brand', $brandName)->delete();

        // 3. Hapus nama Brand-nya
        $brand->delete();
    });

    return redirect()->route('data-master.index')->with('success', 'Brand Kendaraan beserta seluruh data partnya berhasil dihapus!');
}
}