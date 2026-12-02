<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'title',
        'discount_type',
        'discount_value',
        'max_discount_idr',
        'min_order_idr',
        'max_quota',
        'per_user_limit',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'max_discount_idr' => 'integer',
            'min_order_idr' => 'integer',
            'max_quota' => 'integer',
            'used_count' => 'integer',
            'per_user_limit' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(PromoUsage::class);
    }

    public function isCurrentlyValid(): bool
    {
        $now = now();

        return $this->is_active
            && $this->starts_at <= $now
            && $this->ends_at >= $now
            && $this->used_count < $this->max_quota;
    }

    public function calculateDiscount(int $deliveryFeeTotal): int
    {
        if ($deliveryFeeTotal < $this->min_order_idr) {
            return 0;
        }

        if ($this->discount_type === 'percent') {
            $raw = (int) round($deliveryFeeTotal * ($this->discount_value / 100));
            $cap = $this->max_discount_idr ?? $raw;

            return min($raw, $cap, $deliveryFeeTotal);
        }

        return min($this->discount_value, $deliveryFeeTotal);
    }
}
