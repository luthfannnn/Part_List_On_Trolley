<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User; // <-- Pastikan class User di-import kalau beda namespace, tapi biasanya aman tanpa ini

class MasterData extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $guarded = ['id'];

    // Wajib: Beritahu Laravel kalau kolom ini berbentuk array/json
    protected $casts = [
        'model_usages' => 'array',
    ];

    // Fungsi tambahan untuk mempermudah panggil data di Blade nanti
    public function getUsageForVariant($variantName)
    {
        $usages = $this->model_usages ?? [];
        return $usages[$variantName] ?? '-';
    }

    // <-- TAMBAHKAN FUNGSI INI -->
    // Fungsi relasi agar kita tahu MasterData ini milik User siapa
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}