<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourismPlace extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'location', 'main_image_path', 'is_featured', 'sort_order'];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    public function gallery()
    {
        return $this->hasMany(TourismGallery::class)->orderBy('sort_order');
    }
}
