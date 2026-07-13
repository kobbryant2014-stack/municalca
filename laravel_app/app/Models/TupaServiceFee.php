<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TupaServiceFee extends Model
{
    protected $fillable = ['tupa_service_id', 'concept', 'amount', 'currency'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function tupaService()
    {
        return $this->belongsTo(TupaService::class);
    }
}
