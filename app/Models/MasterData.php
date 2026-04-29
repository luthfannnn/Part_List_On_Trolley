<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User; 

class MasterData extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $guarded = ['id'];

    
    protected $casts = [
        'model_usages' => 'array',
    ];

    
    public function getUsageForVariant($variantName)
    {
        $usages = $this->model_usages ?? [];
        return $usages[$variantName] ?? '-';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}