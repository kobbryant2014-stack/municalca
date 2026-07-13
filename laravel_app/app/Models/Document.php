<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = ['document_category_id', 'office_id', 'user_id', 'title', 'slug', 'type', 'year', 'description', 'file_path', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }
}
