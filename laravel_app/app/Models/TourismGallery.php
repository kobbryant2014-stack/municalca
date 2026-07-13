<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourismGallery extends Model
{
    protected $fillable = ['tourism_place_id', 'image_path', 'caption', 'sort_order'];

    public function place()
    {
        return $this->belongsTo(TourismPlace::class, 'tourism_place_id');
    }
}
