<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageSchedule extends Model
{
    protected $fillable = [
        'package_id',
        'departure_date',
        'capacity',
        'seats_booked',
        'status',
        'notes',
    ];

    protected $casts = [
        'departure_date' => 'date',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function getAvailableSeatsAttribute()
    {
        return $this->capacity - $this->seats_booked;
    }
}