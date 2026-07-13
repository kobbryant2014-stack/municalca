<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransparencyLink extends Model
{
    protected $fillable = ['title', 'url', 'description', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
