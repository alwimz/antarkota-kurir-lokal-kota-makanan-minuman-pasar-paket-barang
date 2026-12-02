<?php

namespace App\Services;

use App\Models\CitySetting;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\PromoUsage;
use App\Models\User;
use App\Models\Zone;

class PricingService
{
    /**
     * Calculate local road-adjusted Haversine distance between two zones in km.
     */
    public function haversineDistanceKm(Zone $origin, Zone $destination): float
    {
        if ($origin->id === $destination->id) {
            return 1.80;
        }

        $earthRadiusKm = 6371.0;
        $latFrom = deg2rad($origin->latitude);
        $lonFrom = deg2rad($origin->longitude);
        $latTo = deg2rad($destination->latitude);
        $lonTo = deg2rad($destination->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            (sin($latDelta / 2) ** 2) +
            cos($latFrom) * cos($latTo) * (sin($lonDelta / 2) ** 2)
        ));

        $straightKm = $earthRadiusKm * $angle;
        $roadAdjusted = max(1.5, $straightKm * 1.22);

        return round($roadAdjusted, 2);
    }

    /**
     * Compute transparent delivery quote without paid external APIs.
     *
     * @return array<string, mixed>
     */
    public function quote(
        string $serviceType,
        Zone $origin,
        Zone $destination,
        float $weightKg = 1.0,
        int $estimatedItemCostIdr = 0,
        ?string $promoCodeString = null,
        ?User $customer = null,
    ): array {
        $settings = CitySetting::current();
        $distanceKm = $this->haversineDistanceKm($origin, $destination);

        $baseFare = $origin->base_fare_idr;
        $distanceFare = (int) round($distanceKm * $origin->per_km_fare_idr);
        $weightSurcharge = $this->calculateWeightSurcharge($serviceType, $weightKg, $settings);
        $jastipFee = $this->calculateJastipFee($serviceType, $estimatedItemCostIdr, $settings);

        $subtotalDelivery = $baseFare + $distanceFare + $weightSurcharge + $jastipFee;
        $promoResult = $this->evaluatePromo($promoCodeString, $subtotalDelivery, $customer);

        $deliveryFeeTotal = max(0, $subtotalDelivery - $promoResult['discount_idr']);
        $itemCost = in_array($serviceType, ['makanan', 'minuman', 'pasar'], true)
            ? max(0, $estimatedItemCostIdr)
            : 0;
        $grandTotal = $deliveryFeeTotal + $itemCost;

        $commission = (int) round($deliveryFeeTotal * ($settings->platform_commission_percent / 100));
        $courierNet = max(0, $deliveryFeeTotal - $commission);

        return [
            'service_type' => $serviceType,
            'service_label' => Order::SERVICES[$serviceType] ?? ucfirst($serviceType),
            'origin_zone_id' => $origin->id,
            'origin_zone_name' => $origin->name,
            'destination_zone_id' => $destination->id,
            'destination_zone_name' => $destination->name,
            'distance_km' => $distanceKm,
            'eta_minutes' => max(10, (int) round($distanceKm * 4 + 10)),
            'base_fare_idr' => $baseFare,
            'distance_fare_idr' => $distanceFare,
            'weight_surcharge_idr' => $weightSurcharge,
            'jastip_fee_idr' => $jastipFee,
            'subtotal_delivery_idr' => $subtotalDelivery,
            'discount_idr' => $promoResult['discount_idr'],
            'delivery_fee_total_idr' => $deliveryFeeTotal,
            'estimated_item_cost_idr' => $itemCost,
            'grand_total_idr' => $grandTotal,
            'platform_commission_idr' => $commission,
            'courier_net_earning_idr' => $courierNet,
            'promo_id' => $promoResult['promo_id'],
            'promo_code' => $promoResult['promo_code'],
            'promo_valid' => $promoResult['promo_valid'],
            'promo_message' => $promoResult['promo_message'],
        ];
    }

    private function calculateWeightSurcharge(string $serviceType, float $weightKg, CitySetting $settings): int
    {
        if (! in_array($serviceType, ['paket', 'barang'], true)) {
            return 0;
        }

        $excess = max(0.0, $weightKg - $settings->extra_weight_threshold_kg);
        if ($excess <= 0) {
            return 0;
        }

        return (int) ceil($excess) * $settings->extra_weight_fare_per_kg_idr;
    }

    private function calculateJastipFee(string $serviceType, int $estimatedItemCostIdr, CitySetting $settings): int
    {
        if (! in_array($serviceType, ['makanan', 'minuman', 'pasar'], true)) {
            return 0;
        }

        return $estimatedItemCostIdr > 0 ? $settings->jastip_fee_idr : 0;
    }

    /**
     * @return array{promo_id: ?int, promo_code: ?string, discount_idr: int, promo_valid: bool, promo_message: ?string}
     */
    private function evaluatePromo(?string $promoCodeString, int $subtotalDelivery, ?User $customer): array
    {
        $code = strtoupper(trim((string) $promoCodeString));
        if ($code === '') {
            return [
                'promo_id' => null,
                'promo_code' => null,
                'discount_idr' => 0,
                'promo_valid' => false,
                'promo_message' => null,
            ];
        }

        $promo = PromoCode::where('code', $code)->first();
        if (! $promo || ! $promo->isCurrentlyValid()) {
            return [
                'promo_id' => null,
                'promo_code' => $code,
                'discount_idr' => 0,
                'promo_valid' => false,
                'promo_message' => 'Kode promo tidak ditemukan, kadaluarsa, atau kuota sudah habis.',
            ];
        }

        if ($subtotalDelivery < $promo->min_order_idr) {
            return [
                'promo_id' => null,
                'promo_code' => $code,
                'discount_idr' => 0,
                'promo_valid' => false,
                'promo_message' => 'Minimal ongkir untuk promo ini adalah Rp '.number_format($promo->min_order_idr, 0, ',', '.').'.',
            ];
        }

        if ($customer) {
            $userUsages = PromoUsage::where('promo_code_id', $promo->id)
                ->where('user_id', $customer->id)
                ->count();
            if ($userUsages >= $promo->per_user_limit) {
                return [
                    'promo_id' => null,
                    'promo_code' => $code,
                    'discount_idr' => 0,
                    'promo_valid' => false,
                    'promo_message' => 'Batas pemakaian kode promo untuk akun Anda sudah tercapai.',
                ];
            }
        }

        $discount = $promo->calculateDiscount($subtotalDelivery);

        return [
            'promo_id' => $promo->id,
            'promo_code' => $promo->code,
            'discount_idr' => $discount,
            'promo_valid' => $discount > 0,
            'promo_message' => 'Promo '.$promo->code.' berhasil diterapkan!',
        ];
    }
}
