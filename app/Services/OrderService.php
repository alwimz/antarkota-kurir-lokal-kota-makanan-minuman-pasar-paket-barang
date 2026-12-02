<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\CitySetting;
use App\Models\CourierProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReview;
use App\Models\OrderStatusLog;
use App\Models\PromoCode;
use App\Models\PromoUsage;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(private readonly PricingService $pricingService) {}

    /**
     * Create order atomically with idempotency key, promo quota lock, and Haversine pricing.
     *
     * @param  array<string, mixed>  $data
     */
    public function createOrder(User $customer, array $data, ?string $idempotencyKey = null): Order
    {
        $cleanKey = $idempotencyKey ? trim($idempotencyKey) : null;
        if ($cleanKey === '') {
            $cleanKey = null;
        }

        try {
            return DB::transaction(function () use ($customer, $data, $cleanKey): Order {
                if ($cleanKey !== null) {
                    $existing = Order::with(['items', 'originZone', 'destinationZone', 'statusLogs'])
                        ->where('idempotency_key', $cleanKey)
                        ->where('customer_id', $customer->id)
                        ->first();
                    if ($existing) {
                        return $existing;
                    }
                }

                $origin = Zone::where('id', $data['origin_zone_id'])->where('is_active', true)->first();
                $destination = Zone::where('id', $data['destination_zone_id'])->where('is_active', true)->first();
                if (! $origin || ! $destination) {
                    throw new DomainException(
                        'Zona kecamatan asal atau tujuan tidak aktif atau tidak ditemukan.',
                        422,
                        'INVALID_ZONE',
                    );
                }

                $items = $data['items'] ?? [];
                $itemCost = (int) ($data['estimated_item_cost_idr'] ?? 0);
                if ($itemCost === 0 && ! empty($items)) {
                    $itemCost = collect($items)->sum(fn (array $i) => ((int) ($i['qty'] ?? 1)) * ((int) ($i['estimated_price_idr'] ?? 0)));
                }

                $promoInput = strtoupper(trim((string) ($data['promo_code'] ?? '')));
                $quote = $this->pricingService->quote(
                    serviceType: (string) $data['service_type'],
                    origin: $origin,
                    destination: $destination,
                    weightKg: (float) ($data['estimated_weight_kg'] ?? 1.0),
                    estimatedItemCostIdr: $itemCost,
                    promoCodeString: null,
                    customer: $customer,
                );

                $promoId = null;
                $discount = 0;
                if ($promoInput !== '') {
                    $promoResult = $this->consumePromoAtomically($promoInput, $quote['subtotal_delivery_idr'], $customer);
                    $promoId = $promoResult['promo_id'];
                    $discount = $promoResult['discount_idr'];
                }

                $deliveryFeeTotal = max(0, $quote['subtotal_delivery_idr'] - $discount);
                $grandTotal = $deliveryFeeTotal + $quote['estimated_item_cost_idr'];
                $commissionPercent = (float) (CitySetting::current()->platform_commission_percent);
                $commission = (int) round($deliveryFeeTotal * ($commissionPercent / 100));
                $courierNet = max(0, $deliveryFeeTotal - $commission);

                $order = new Order;
                $order->fill([
                    'service_type' => $data['service_type'],
                    'payment_method' => $data['payment_method'],
                    'origin_zone_id' => $origin->id,
                    'destination_zone_id' => $destination->id,
                    'pickup_address' => $data['pickup_address'],
                    'pickup_contact_name' => $data['pickup_contact_name'],
                    'pickup_contact_phone' => $data['pickup_contact_phone'],
                    'dropoff_address' => $data['dropoff_address'],
                    'recipient_name' => $data['recipient_name'],
                    'recipient_phone' => $data['recipient_phone'],
                    'merchant_name' => $data['merchant_name'] ?? null,
                    'package_description' => $data['package_description'] ?? null,
                    'is_fragile' => (bool) ($data['is_fragile'] ?? false),
                    'estimated_weight_kg' => (float) ($data['estimated_weight_kg'] ?? 1.0),
                    'estimated_item_cost_idr' => $quote['estimated_item_cost_idr'],
                    'customer_notes' => $data['customer_notes'] ?? null,
                ]);

                $order->resi_number = $this->generateUniqueResi();
                $order->idempotency_key = $cleanKey;
                $order->customer_id = $customer->id;
                $order->status = 'menunggu_kurir';
                $order->distance_km = $quote['distance_km'];
                $order->base_fare_idr = $quote['base_fare_idr'];
                $order->distance_fare_idr = $quote['distance_fare_idr'];
                $order->weight_surcharge_idr = $quote['weight_surcharge_idr'];
                $order->jastip_fee_idr = $quote['jastip_fee_idr'];
                $order->promo_code_id = $promoId;
                $order->discount_idr = $discount;
                $order->delivery_fee_total_idr = $deliveryFeeTotal;
                $order->grand_total_idr = $grandTotal;
                $order->platform_commission_idr = $commission;
                $order->courier_net_earning_idr = $courierNet;
                $order->handover_pin = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
                $order->save();

                if ($promoId !== null) {
                    PromoUsage::create([
                        'promo_code_id' => $promoId,
                        'user_id' => $customer->id,
                        'order_id' => $order->id,
                        'discount_idr' => $discount,
                    ]);
                }

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_name' => $item['item_name'],
                        'qty' => (int) ($item['qty'] ?? 1),
                        'unit' => $item['unit'] ?? null,
                        'notes' => $item['notes'] ?? null,
                        'estimated_price_idr' => (int) ($item['estimated_price_idr'] ?? 0),
                    ]);
                }

                OrderStatusLog::create([
                    'order_id' => $order->id,
                    'actor_id' => $customer->id,
                    'from_status' => null,
                    'to_status' => 'menunggu_kurir',
                    'note' => 'Order dibuat oleh pelanggan, mencari mitra kurir terdekat.',
                ]);

                return $order->load(['items', 'originZone', 'destinationZone', 'statusLogs']);
            });
        } catch (UniqueConstraintViolationException $e) {
            if ($cleanKey !== null) {
                $existing = Order::with(['items', 'originZone', 'destinationZone', 'statusLogs'])
                    ->where('idempotency_key', $cleanKey)
                    ->where('customer_id', $customer->id)
                    ->first();
                if ($existing) {
                    return $existing;
                }
            }

            throw $e;
        }
    }

    /**
     * Cancel order atomically and restore promo quota if used.
     */
    public function cancelOrder(Order $order, User $actor, string $reason = 'Dibatalkan'): Order
    {
        return DB::transaction(function () use ($order, $actor, $reason): Order {
            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $allowed = $actor->isAdmin()
                ? ['menunggu_kurir', 'menuju_jemput']
                : ['menunggu_kurir'];

            if (! in_array($locked->status, $allowed, true)) {
                throw new DomainException(
                    'Order tidak dapat dibatalkan karena sudah diproses atau diambil kurir.',
                    409,
                    'ORDER_CANNOT_BE_CANCELLED',
                );
            }

            $from = $locked->status;
            $locked->status = 'dibatalkan';
            $locked->cancel_reason = $reason;
            $locked->cancelled_at = now();
            $locked->save();

            if ($locked->promo_code_id !== null) {
                $promo = PromoCode::where('id', $locked->promo_code_id)->lockForUpdate()->first();
                if ($promo && $promo->used_count > 0) {
                    $promo->used_count = $promo->used_count - 1;
                    $promo->save();
                }
                PromoUsage::where('order_id', $locked->id)->delete();
            }

            OrderStatusLog::create([
                'order_id' => $locked->id,
                'actor_id' => $actor->id,
                'from_status' => $from,
                'to_status' => 'dibatalkan',
                'note' => $reason,
            ]);

            return $locked->fresh(['items', 'originZone', 'destinationZone', 'statusLogs']);
        });
    }

    /**
     * Submit customer rating 1-5 and update courier average rating atomically.
     */
    public function submitReview(Order $order, User $customer, int $rating, ?string $comment): OrderReview
    {
        return DB::transaction(function () use ($order, $customer, $rating, $comment): OrderReview {
            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'selesai' || $locked->courier_id === null) {
                throw new DomainException('Ulasan hanya dapat dikirim setelah order selesai.', 422, 'ORDER_NOT_COMPLETED');
            }

            if (OrderReview::where('order_id', $locked->id)->exists()) {
                throw new DomainException('Anda sudah memberi ulasan untuk pesanan ini.', 409, 'REVIEW_ALREADY_EXISTS');
            }

            $review = OrderReview::create([
                'order_id' => $locked->id,
                'customer_id' => $customer->id,
                'courier_id' => $locked->courier_id,
                'rating' => $rating,
                'comment' => $comment,
            ]);

            $avg = OrderReview::where('courier_id', $locked->courier_id)->avg('rating') ?? 5.0;
            CourierProfile::where('user_id', $locked->courier_id)->update([
                'rating_avg' => round((float) $avg, 2),
            ]);

            return $review;
        });
    }

    /**
     * @return array{promo_id: int, discount_idr: int}
     */
    private function consumePromoAtomically(string $code, int $subtotalDelivery, User $customer): array
    {
        $promo = PromoCode::where('code', $code)->lockForUpdate()->first();
        if (! $promo || ! $promo->isCurrentlyValid()) {
            throw new DomainException(
                'Kode promo tidak berlaku atau kuota sudah habis.',
                422,
                'PROMO_UNAVAILABLE',
                ['promo_code' => ['Kode promo tidak valid atau kuota habis.']],
            );
        }

        if ($subtotalDelivery < $promo->min_order_idr) {
            throw new DomainException(
                'Minimal ongkir promo belum terpenuhi.',
                422,
                'PROMO_MIN_ORDER',
                ['promo_code' => ['Minimal ongkir belum terpenuhi.']],
            );
        }

        $usedByUser = PromoUsage::where('promo_code_id', $promo->id)
            ->where('user_id', $customer->id)
            ->count();
        if ($usedByUser >= $promo->per_user_limit) {
            throw new DomainException(
                'Batas penggunaan promo per pengguna telah tercapai.',
                422,
                'PROMO_USER_LIMIT',
                ['promo_code' => ['Anda sudah menggunakan promo ini.']],
            );
        }

        $discount = $promo->calculateDiscount($subtotalDelivery);
        $promo->used_count = $promo->used_count + 1;
        $promo->save();

        return [
            'promo_id' => $promo->id,
            'discount_idr' => $discount,
        ];
    }

    private function generateUniqueResi(): string
    {
        do {
            $resi = 'AK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('resi_number', $resi)->exists());

        return $resi;
    }
}
