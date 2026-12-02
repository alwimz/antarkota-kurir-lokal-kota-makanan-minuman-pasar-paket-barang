<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodReconciliation extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_RECONCILED = 'reconciled';

    protected $fillable = [
        'order_id',
        'courier_user_id',
        'payment_method',
        'cash_collected_idr',
        'platform_commission_idr',
    ];

    protected function casts(): array
    {
        return [
            'cash_collected_idr' => 'integer',
            'platform_commission_idr' => 'integer',
            'reconciled_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_user_id');
    }

    public function reconciler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }
}
