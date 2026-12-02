<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourierProfile extends Model
{
    public const STATUS_PENDING = 'pending_verification';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'home_zone_id',
        'vehicle_type',
        'vehicle_plate',
    ];

    protected function casts(): array
    {
        return [
            'is_online' => 'boolean',
            'deposit_balance_idr' => 'integer',
            'rating_avg' => 'float',
            'completed_orders_count' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function homeZone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'home_zone_id');
    }

    public function isVerifiedActive(): bool
    {
        return $this->verification_status === self::STATUS_ACTIVE;
    }

    public function maskedPlate(): string
    {
        $parts = preg_split('/\s+/', trim($this->vehicle_plate)) ?: [];
        if (count($parts) >= 3) {
            return $parts[0].' '.substr($parts[1], 0, 1).'*** '.$parts[2];
        }

        return substr($this->vehicle_plate, 0, 2).'***';
    }
}
