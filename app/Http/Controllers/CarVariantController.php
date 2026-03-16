<?php

namespace App\Http\Controllers;

use App\Models\CarVariant;
use Illuminate\Http\Request;

class CarVariantController extends Controller
{
    // Menyimpan nama model baru (contoh: "8T", "Jolion")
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

    // Menghapus nama model
    public function destroy($id)
    {
        $variant = CarVariant::findOrFail($id);
        $variant->delete();

        return back()->with('success', 'Model Kendaraan berhasil dihapus!');
    }
}