<?php

namespace App\Http\Controllers;

use App\Models\CarBrand;
use App\Models\MasterData; 
use App\Models\CarVariant; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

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
        
        MasterData::where('car_brand', $brandName)->delete();

       
        CarVariant::where('brand', $brandName)->delete();

        
        $brand->delete();
    });

    return redirect()->route('data-master.index')->with('success', 'Brand Kendaraan beserta seluruh data partnya berhasil dihapus!');
}
}