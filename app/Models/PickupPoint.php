<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupPoint extends Model
{
    protected $fillable = [
        'name',
        'address',
        'maps_url',
    ];

    public function packages()
    {
        return $this->belongsToMany(
            Package::class,
            'package_pickup_points'
        )->withPivot('sequence')
         ->withTimestamps();
    }
}