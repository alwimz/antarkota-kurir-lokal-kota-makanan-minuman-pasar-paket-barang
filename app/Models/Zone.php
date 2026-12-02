<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    protected $fillable = [
        'code',
        'name',
        'subdistricts',
        'latitude',
        'longitude',
        'base_fare_idr',
        'per_km_fare_idr',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'base_fare_idr' => 'integer',
            'per_km_fare_idr' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function originOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'origin_zone_id');
    }

    public function destinationOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'destination_zone_id');
    }

    public function couriers(): HasMany
    {
        return $this->hasMany(CourierProfile::class, 'home_zone_id');
    }
}
