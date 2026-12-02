<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\DomainException;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuoteOrderRequest;
use App\Models\CitySetting;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\Zone;
use App\Services\PricingService;
use App\Support\OrderSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AntarKota API sehat dan siap melayani.',
            'data' => [
                'status' => 'ok',
                'app' => 'AntarKota',
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    }

    public function zones(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $query = Zone::where('is_active', true)->orderBy('name');

        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('subdistricts', 'like', "%{$escaped}%")
                    ->orWhere('code', 'like', "%{$escaped}%");
            });
        }

        $zones = $query->limit(100)->get(['id', 'code', 'name', 'subdistricts', 'latitude', 'longitude', 'base_fare_idr', 'per_km_fare_idr']);

        return response()->json([
            'success' => true,
            'message' => 'Daftar zona kecamatan aktif.',
            'data' => $zones,
        ]);
    }

    public function activePromos(): JsonResponse
    {
        $now = now();
        $promos = PromoCode::where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->whereColumn('used_count', '<', 'max_quota')
            ->orderByDesc('id')
            ->limit(20)
            ->get(['id', 'code', 'title', 'discount_type', 'discount_value', 'max_discount_idr', 'min_order_idr', 'ends_at']);

        return response()->json([
            'success' => true,
            'message' => 'Daftar kode promo aktif.',
            'data' => $promos,
        ]);
    }

    public function publicSettings(): JsonResponse
    {
        $settings = CitySetting::current();

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan publik AntarKota.',
            'data' => [
                'city_name' => $settings->city_name,
                'jastip_fee_idr' => $settings->jastip_fee_idr,
                'extra_weight_threshold_kg' => $settings->extra_weight_threshold_kg,
                'extra_weight_fare_per_kg_idr' => $settings->extra_weight_fare_per_kg_idr,
                'min_courier_deposit_idr' => $settings->min_courier_deposit_idr,
                'support_whatsapp' => $settings->support_whatsapp,
                'services' => collect(Order::SERVICES)->map(fn ($label, $code) => [
                    'code' => $code,
                    'label' => $label,
                    'uses_talangan' => in_array($code, ['makanan', 'minuman', 'pasar'], true),
                ])->values()->all(),
            ],
        ]);
    }

    public function quote(QuoteOrderRequest $request, PricingService $pricingService): JsonResponse
    {
        $validated = $request->validated();
        $origin = Zone::where('id', $validated['origin_zone_id'])->where('is_active', true)->first();
        $destination = Zone::where('id', $validated['destination_zone_id'])->where('is_active', true)->first();

        if (! $origin || ! $destination) {
            throw new DomainException('Zona asal atau tujuan tidak aktif.', 422, 'ZONE_INACTIVE');
        }

        $quote = $pricingService->quote(
            serviceType: $validated['service_type'],
            origin: $origin,
            destination: $destination,
            weightKg: (float) ($validated['estimated_weight_kg'] ?? 1.0),
            estimatedItemCostIdr: (int) ($validated['estimated_item_cost_idr'] ?? 0),
            promoCodeString: $validated['promo_code'] ?? null,
            customer: auth('sanctum')->user(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Estimasi tarif ongkir berhasil dihitung.',
            'data' => $quote,
        ]);
    }

    public function track(string $resi): JsonResponse
    {
        $cleanResi = strtoupper(trim($resi));
        $order = Order::where('resi_number', $cleanResi)->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor resi tidak ditemukan. Pastikan format AK-YYYYMMDD-XXXX benar.',
                'error_code' => 'RESI_NOT_FOUND',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data pelacakan resi ditemukan.',
            'data' => OrderSerializer::publicTrack($order),
        ]);
    }
}
