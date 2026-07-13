<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TupaServiceRequirement extends Model
{
    protected $fillable = ['tupa_service_id', 'description', 'sort_order'];

    public function tupaService()
    {
        return $this->belongsTo(TupaService::class);
    }
}
