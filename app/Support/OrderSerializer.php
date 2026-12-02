<?php

namespace App\Support;

use App\Models\Order;

class OrderSerializer
{
    /**
     * Strictly sanitized public tracking payload (no PIN, no phone, no exact street address, no wallet/commission).
     *
     * @return array<string, mixed>
     */
    public static function publicTrack(Order $order): array
    {
        $order->loadMissing(['originZone', 'destinationZone', 'courier.courierProfile', 'statusLogs']);

        $courierSummary = null;
        if ($order->courier) {
            $firstName = explode(' ', trim($order->courier->name))[0];
            $profile = $order->courier->courierProfile;
            $courierSummary = [
                'first_name' => $firstName,
                'vehicle_type' => $profile?->vehicle_type,
                'masked_plate' => $profile?->maskedPlate(),
                'rating_avg' => $profile?->rating_avg ?? 5.0,
            ];
        }

        return [
            'resi_number' => $order->resi_number,
            'service_type' => $order->service_type,
            'service_label' => $order->serviceLabel(),
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'distance_km' => $order->distance_km,
            'eta_minutes' => max(8, (int) round($order->distance_km * 4 + 8)),
            'origin_zone' => [
                'id' => $order->originZone->id,
                'code' => $order->originZone->code,
                'name' => $order->originZone->name,
                'latitude' => $order->originZone->latitude,
                'longitude' => $order->originZone->longitude,
            ],
            'destination_zone' => [
                'id' => $order->destinationZone->id,
                'code' => $order->destinationZone->code,
                'name' => $order->destinationZone->name,
                'latitude' => $order->destinationZone->latitude,
                'longitude' => $order->destinationZone->longitude,
            ],
            'courier' => $courierSummary,
            'pickup_proof_photo_url' => self::publicStorageUrl($order->pickup_proof_photo),
            'delivery_proof_photo_url' => self::publicStorageUrl($order->delivery_proof_photo),
            'logs' => $order->statusLogs->map(fn ($log) => [
                'from_status' => $log->from_status,
                'to_status' => $log->to_status,
                'status_label' => Order::STATUSES[$log->to_status] ?? $log->to_status,
                'note' => $log->note,
                'created_at' => $log->created_at?->toIso8601String(),
                'time_label' => $log->created_at?->format('H:i'),
            ])->values()->all(),
            'created_at' => $order->created_at?->toIso8601String(),
        ];
    }

    /**
     * Customer-facing order payload (includes handover_pin for recipient).
     *
     * @return array<string, mixed>
     */
    public static function customerOrder(Order $order): array
    {
        $order->loadMissing(['originZone', 'destinationZone', 'courier.courierProfile', 'items', 'statusLogs', 'review']);

        return [
            'id' => $order->id,
            'resi_number' => $order->resi_number,
            'service_type' => $order->service_type,
            'service_label' => $order->serviceLabel(),
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'payment_method' => $order->payment_method,
            'payment_label' => $order->paymentLabel(),
            'origin_zone' => self::zoneSummary($order->originZone),
            'destination_zone' => self::zoneSummary($order->destinationZone),
            'pickup_address' => $order->pickup_address,
            'pickup_contact_name' => $order->pickup_contact_name,
            'pickup_contact_phone' => $order->pickup_contact_phone,
            'dropoff_address' => $order->dropoff_address,
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'merchant_name' => $order->merchant_name,
            'package_description' => $order->package_description,
            'is_fragile' => $order->is_fragile,
            'estimated_weight_kg' => $order->estimated_weight_kg,
            'distance_km' => $order->distance_km,
            'eta_minutes' => max(8, (int) round($order->distance_km * 4 + 8)),
            'base_fare_idr' => $order->base_fare_idr,
            'distance_fare_idr' => $order->distance_fare_idr,
            'weight_surcharge_idr' => $order->weight_surcharge_idr,
            'jastip_fee_idr' => $order->jastip_fee_idr,
            'discount_idr' => $order->discount_idr,
            'delivery_fee_total_idr' => $order->delivery_fee_total_idr,
            'estimated_item_cost_idr' => $order->estimated_item_cost_idr,
            'grand_total_idr' => $order->grand_total_idr,
            'handover_pin' => $order->handover_pin,
            'customer_notes' => $order->customer_notes,
            'cancel_reason' => $order->cancel_reason,
            'pickup_proof_photo_url' => self::publicStorageUrl($order->pickup_proof_photo),
            'delivery_proof_photo_url' => self::publicStorageUrl($order->delivery_proof_photo),
            'courier' => $order->courier ? [
                'id' => $order->courier->id,
                'name' => $order->courier->name,
                'phone' => $order->courier->phone,
                'vehicle_type' => $order->courier->courierProfile?->vehicle_type,
                'vehicle_plate' => $order->courier->courierProfile?->vehicle_plate,
                'rating_avg' => $order->courier->courierProfile?->rating_avg ?? 5.0,
            ] : null,
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'qty' => $item->qty,
                'unit' => $item->unit,
                'notes' => $item->notes,
                'estimated_price_idr' => $item->estimated_price_idr,
            ])->values()->all(),
            'logs' => $order->statusLogs->map(fn ($log) => [
                'from_status' => $log->from_status,
                'to_status' => $log->to_status,
                'status_label' => Order::STATUSES[$log->to_status] ?? $log->to_status,
                'note' => $log->note,
                'created_at' => $log->created_at?->toIso8601String(),
                'time_label' => $log->created_at?->format('H:i'),
            ])->values()->all(),
            'review' => $order->review ? [
                'id' => $order->review->id,
                'rating' => $order->review->rating,
                'comment' => $order->review->comment,
                'created_at' => $order->review->created_at?->toIso8601String(),
            ] : null,
            'created_at' => $order->created_at?->toIso8601String(),
            'completed_at' => $order->completed_at?->toIso8601String(),
        ];
    }

    /**
     * Courier pool listing (never exposes handover_pin).
     *
     * @return array<string, mixed>
     */
    public static function courierPoolOrder(Order $order): array
    {
        $order->loadMissing(['originZone', 'destinationZone', 'items']);

        $summary = $order->isTalanganService()
            ? $order->items->count().' item'.($order->estimated_item_cost_idr > 0 ? ' • Talangan Rp '.number_format($order->estimated_item_cost_idr, 0, ',', '.') : '')
            : ($order->package_description ?: 'Pengiriman '.number_format($order->estimated_weight_kg, 1).' kg').' • '.number_format($order->estimated_weight_kg, 1).' kg';

        return [
            'id' => $order->id,
            'resi_number' => $order->resi_number,
            'service_type' => $order->service_type,
            'service_label' => $order->serviceLabel(),
            'status' => $order->status,
            'payment_method' => $order->payment_method,
            'payment_label' => $order->paymentLabel(),
            'origin_zone' => self::zoneSummary($order->originZone),
            'destination_zone' => self::zoneSummary($order->destinationZone),
            'merchant_name' => $order->merchant_name,
            'distance_km' => $order->distance_km,
            'estimated_weight_kg' => $order->estimated_weight_kg,
            'estimated_item_cost_idr' => $order->estimated_item_cost_idr,
            'delivery_fee_total_idr' => $order->delivery_fee_total_idr,
            'courier_net_earning_idr' => $order->courier_net_earning_idr,
            'grand_total_idr' => $order->grand_total_idr,
            'is_fragile' => $order->is_fragile,
            'summary' => $summary,
            'created_at' => $order->created_at?->toIso8601String(),
        ];
    }

    /**
     * Assigned courier active/history order (NEVER exposes handover_pin!).
     *
     * @return array<string, mixed>
     */
    public static function courierOrder(Order $order): array
    {
        $order->loadMissing(['originZone', 'destinationZone', 'customer', 'items', 'statusLogs']);

        return [
            'id' => $order->id,
            'resi_number' => $order->resi_number,
            'service_type' => $order->service_type,
            'service_label' => $order->serviceLabel(),
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'payment_method' => $order->payment_method,
            'payment_label' => $order->paymentLabel(),
            'origin_zone' => self::zoneSummary($order->originZone),
            'destination_zone' => self::zoneSummary($order->destinationZone),
            'pickup_address' => $order->pickup_address,
            'pickup_contact_name' => $order->pickup_contact_name,
            'pickup_contact_phone' => $order->pickup_contact_phone,
            'dropoff_address' => $order->dropoff_address,
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'merchant_name' => $order->merchant_name,
            'package_description' => $order->package_description,
            'is_fragile' => $order->is_fragile,
            'estimated_weight_kg' => $order->estimated_weight_kg,
            'distance_km' => $order->distance_km,
            'delivery_fee_total_idr' => $order->delivery_fee_total_idr,
            'estimated_item_cost_idr' => $order->estimated_item_cost_idr,
            'grand_total_idr' => $order->grand_total_idr,
            'platform_commission_idr' => $order->platform_commission_idr,
            'courier_net_earning_idr' => $order->courier_net_earning_idr,
            'customer_notes' => $order->customer_notes,
            'pickup_proof_photo_url' => self::publicStorageUrl($order->pickup_proof_photo),
            'delivery_proof_photo_url' => self::publicStorageUrl($order->delivery_proof_photo),
            'customer' => [
                'id' => $order->customer->id,
                'name' => $order->customer->name,
                'phone' => $order->customer->phone,
            ],
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'qty' => $item->qty,
                'unit' => $item->unit,
                'notes' => $item->notes,
                'estimated_price_idr' => $item->estimated_price_idr,
            ])->values()->all(),
            'logs' => $order->statusLogs->map(fn ($log) => [
                'from_status' => $log->from_status,
                'to_status' => $log->to_status,
                'status_label' => Order::STATUSES[$log->to_status] ?? $log->to_status,
                'note' => $log->note,
                'created_at' => $log->created_at?->toIso8601String(),
                'time_label' => $log->created_at?->format('H:i'),
            ])->values()->all(),
            'created_at' => $order->created_at?->toIso8601String(),
            'completed_at' => $order->completed_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function zoneSummary($zone): array
    {
        return [
            'id' => $zone->id,
            'code' => $zone->code,
            'name' => $zone->name,
            'subdistricts' => $zone->subdistricts,
            'latitude' => $zone->latitude,
            'longitude' => $zone->longitude,
        ];
    }

    public static function publicStorageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
