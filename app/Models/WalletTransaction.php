<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    protected $fillable = [
        'courier_user_id',
        'order_id',
        'type',
        'amount_idr',
        'balance_before_idr',
        'balance_after_idr',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount_idr' => 'integer',
            'balance_before_idr' => 'integer',
            'balance_after_idr' => 'integer',
        ];
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_user_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
