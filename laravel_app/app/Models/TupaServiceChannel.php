<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TupaServiceChannel extends Model
{
    protected $fillable = ['tupa_service_id', 'name', 'url', 'is_virtual', 'instructions', 'sort_order'];

    protected $casts = [
        'is_virtual' => 'boolean',
    ];

    public function tupaService()
    {
        return $this->belongsTo(TupaService::class);
    }
}
