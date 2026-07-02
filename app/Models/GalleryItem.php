<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['album_id', 'title', 'file_path', 'file_type', 'alt_text', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function album()
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }
}
