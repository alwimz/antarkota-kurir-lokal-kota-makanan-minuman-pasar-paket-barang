<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const SERVICES = [
        'makanan' => 'Makanan',
        'minuman' => 'Minuman',
        'pasar' => 'Pasar',
        'paket' => 'Paket',
        'barang' => 'Barang',
    ];

    public const STATUSES = [
        'menunggu_kurir' => 'Menunggu Kurir',
        'menuju_jemput' => 'Menuju Jemput',
        'belanja_diambil' => 'Belanja / Diambil',
        'dalam_pengantaran' => 'Dalam Pengantaran',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PAYMENT_METHODS = [
        'tunai_penjemput' => 'Tunai di Penjemput',
        'cod_penerima' => 'COD di Penerima (Talangan Kurir)',
        'saldo_transfer' => 'Transfer / Saldo',
    ];

    /**
     * Only customer-entered delivery fields are fillable; status, fees,
     * courier_id, handover_pin, and commissions are assigned explicitly by Services.
     *
     * @var list<string>
     */
    protected $fillable = [
        'service_type',
        'payment_method',
        'origin_zone_id',
        'destination_zone_id',
        'pickup_address',
        'pickup_contact_name',
        'pickup_contact_phone',
        'dropoff_address',
        'recipient_name',
        'recipient_phone',
        'merchant_name',
        'package_description',
        'is_fragile',
        'estimated_weight_kg',
        'estimated_item_cost_idr',
        'customer_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_fragile' => 'boolean',
            'estimated_weight_kg' => 'float',
            'distance_km' => 'float',
            'base_fare_idr' => 'integer',
            'distance_fare_idr' => 'integer',
            'weight_surcharge_idr' => 'integer',
            'jastip_fee_idr' => 'integer',
            'discount_idr' => 'integer',
            'delivery_fee_total_idr' => 'integer',
            'estimated_item_cost_idr' => 'integer',
            'grand_total_idr' => 'integer',
            'platform_commission_idr' => 'integer',
            'courier_net_earning_idr' => 'integer',
            'accepted_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'in_transit_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function originZone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'origin_zone_id');
    }

    public function destinationZone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'destination_zone_id');
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('created_at');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class)->orderBy('created_at');
    }

    public function review(): HasOne
    {
        return $this->hasOne(OrderReview::class);
    }

    public function codReconciliation(): HasOne
    {
        return $this->hasOne(CodReconciliation::class);
    }

    public function isTalanganService(): bool
    {
        return in_array($this->service_type, ['makanan', 'minuman', 'pasar'], true);
    }

    public function serviceLabel(): string
    {
        return self::SERVICES[$this->service_type] ?? ucfirst($this->service_type);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }
}
