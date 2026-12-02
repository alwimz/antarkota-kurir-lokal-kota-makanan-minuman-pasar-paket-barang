<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'item_name',
        'qty',
        'unit',
        'notes',
        'estimated_price_idr',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'estimated_price_idr' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
