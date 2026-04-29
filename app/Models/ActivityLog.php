<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MasterData;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'master_data_id',
        'field',
        'old_value',
        'new_value'
    ];

    public function masterData()
    {
        return $this->belongsTo(MasterData::class, 'master_data_id')->withTrashed();
    }
}