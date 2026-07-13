<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicOffice extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'public_attention',
        'is_active',
        'contact_email',
        'phone',
        'sort_order',
    ];

    protected $casts = [
        'public_attention' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tupaServices()
    {
        return $this->hasMany(TupaService::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }
}
