<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'region',
        'description',
        'image',
        'is_active',
    ];  

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function galleryAlbums()
    {
        return $this->hasMany(GalleryAlbum::class);
    }
}