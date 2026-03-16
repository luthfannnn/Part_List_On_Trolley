<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrolleyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarVariantController;
use App\Http\Controllers\CarController; // Pastikan ini yang dipanggil
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ==========================================
    // DATA MASTER (Menggunakan CarController)
    // ==========================================
    Route::get('/data-master', [CarController::class, 'index'])->name('data-master.index');
    Route::post('/data-master/import', [CarController::class, 'import'])->name('data-master.import');
    Route::delete('/data-master/destroy-all', [CarController::class, 'destroyAll'])->name('data-master.destroy-all');
    
    // Route Download Template (HANYA SATU INI SAJA, JANGAN ADA DUPLIKAT)
    Route::get('/data-master/download-template', [CarController::class, 'downloadTemplate'])->name('data-master.template');
    
    Route::get('/data-master/create', [CarController::class, 'create'])->name('data-master.create');
    Route::post('/data-master/store', [CarController::class, 'store'])->name('data-master.store');
    Route::get('/data-master/{id}/edit', [CarController::class, 'edit'])->name('data-master.edit');
    Route::put('/data-master/{id}', [CarController::class, 'update'])->name('data-master.update');
    Route::delete('/data-master/{id}', [CarController::class, 'destroy'])->name('data-master.destroy');
    
    // AJAX Routes
    Route::get('/data-master/get-stations', [CarController::class, 'getStationsByBrand'])->name('data-master.get-stations');
    Route::get('/data-master/get-trolleys', [CarController::class, 'getTrolleys']);

    // ==========================================
    // KELOLA MODEL KENDARAAN (CUSTOM HEADER)
    // ==========================================
    Route::post('/car-variants', [CarVariantController::class, 'store'])->name('car-variants.store');
    Route::delete('/car-variants/{id}', [CarVariantController::class, 'destroy'])->name('car-variants.destroy');

    // ==========================================
    // MANAJEMEN TROLLEY
    // ==========================================
    Route::get('/manajemen-trolley', [TrolleyController::class, 'index'])->name('trolley.index');
    Route::get('/manajemen-trolley/export/excel', [TrolleyController::class, 'exportExcel'])->name('trolley.export.excel');
    Route::get('/manajemen-trolley/export/pdf', [TrolleyController::class, 'exportPdf'])->name('trolley.export.pdf');
    Route::get('/manajemen-trolley/get-trolleys', [TrolleyController::class, 'getTrolleys'])->name('trolley.get-trolleys');

    // Route untuk kelola Brand / Kendaraan Utama
    Route::post('/car-brands', [\App\Http\Controllers\CarBrandController::class, 'store'])->name('car-brands.store');
    Route::delete('/car-brands/{id}', [\App\Http\Controllers\CarBrandController::class, 'destroy'])->name('car-brands.destroy');
});

Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    
    return redirect('/');
})->name('logout');

Route::get('/debug-php', function() {
    return [
        'xmlwriter_loaded' => extension_loaded('xmlwriter'),
        'zip_loaded' => extension_loaded('zip'),
        'all_extensions' => get_loaded_extensions(),
    ];
});

require __DIR__.'/auth.php';