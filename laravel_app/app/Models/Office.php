<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'responsible', 'functions', 'contact_email', 'phone', 'description'];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
