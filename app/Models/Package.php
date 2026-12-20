<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'destination_id',
        'name',
        'slug',
        'price',
        'duration',
        'description',
        'facilities',
        'itinerary',
        'image',
        'is_active',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function pickupPoints()
    {
        return $this->belongsToMany(
            PickupPoint::class,
            'package_pickup_points'
        )->withPivot('sequence')
         ->withTimestamps();
    }

    public function schedules()
    {
        return $this->hasMany(PackageSchedule::class);
    }

    public function galleryAlbums()
    {
        return $this->hasMany(GalleryAlbum::class);
    }
}
