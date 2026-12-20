<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagePickupPoint extends Model
{
    protected $fillable = [
        'package_id',
        'pickup_point_id',
        'sequence',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function pickupPoint()
    {
        return $this->belongsTo(PickupPoint::class);
    }
}