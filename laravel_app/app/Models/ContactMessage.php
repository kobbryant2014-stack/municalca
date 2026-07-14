<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'is_read', 'privacy_accepted_at'];

    protected $casts = [
        'is_read' => 'boolean',
        'privacy_accepted_at' => 'datetime',
    ];
}
