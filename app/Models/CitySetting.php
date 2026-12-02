<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitySetting extends Model
{
    protected $fillable = [
        'city_name',
        'platform_commission_percent',
        'jastip_fee_idr',
        'extra_weight_threshold_kg',
        'extra_weight_fare_per_kg_idr',
        'min_courier_deposit_idr',
        'support_whatsapp',
    ];

    protected function casts(): array
    {
        return [
            'platform_commission_percent' => 'float',
            'jastip_fee_idr' => 'integer',
            'extra_weight_threshold_kg' => 'float',
            'extra_weight_fare_per_kg_idr' => 'integer',
            'min_courier_deposit_idr' => 'integer',
        ];
    }

    public static function current(): self
    {
        return self::first() ?? new self([
            'city_name' => 'Kota Malang',
            'platform_commission_percent' => 15.0,
            'jastip_fee_idr' => 3000,
            'extra_weight_threshold_kg' => 5.0,
            'extra_weight_fare_per_kg_idr' => 2000,
            'min_courier_deposit_idr' => 20000,
            'support_whatsapp' => '081234567890',
        ]);
    }
}
