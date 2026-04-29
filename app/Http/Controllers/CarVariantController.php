<?php

namespace App\Http\Controllers;

use App\Models\CarVariant;
use Illuminate\Http\Request;

class CarVariantController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string',
            'variant_name' => 'required|string|max:50'
        ]);

        CarVariant::create([
            'brand' => strtoupper($request->brand),
            'variant_name' => strtoupper($request->variant_name),
        ]);

        return back()->with('success', 'Model Kendaraan berhasil ditambahkan!');
    }

    
    public function destroy($id)
    {
        $variant = CarVariant::findOrFail($id);
        $variant->delete();

        return back()->with('success', 'Model Kendaraan berhasil dihapus!');
    }
}