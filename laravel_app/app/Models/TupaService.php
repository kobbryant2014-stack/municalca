<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TupaService extends Model
{
    protected $fillable = [
        'public_office_id',
        'name',
        'slug',
        'procedure_number',
        'summary',
        'keywords',
        'term_days',
        'fee_amount',
        'responsible_office',
        'consultation_office',
        'channel_summary',
        'requires_normative_validation',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'keywords' => 'array',
        'fee_amount' => 'decimal:2',
        'requires_normative_validation' => 'boolean',
    ];

    public function publicOffice()
    {
        return $this->belongsTo(PublicOffice::class);
    }

    public function requirements()
    {
        return $this->hasMany(TupaServiceRequirement::class)->orderBy('sort_order');
    }

    public function channels()
    {
        return $this->hasMany(TupaServiceChannel::class)->orderBy('sort_order');
    }

    public function fees()
    {
        return $this->hasMany(TupaServiceFee::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }
}
