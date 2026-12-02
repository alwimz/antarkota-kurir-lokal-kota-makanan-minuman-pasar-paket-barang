<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\DomainException;
use App\Http\Controllers\Controller;
use App\Models\CourierProfile;
use App\Models\Order;
use App\Services\CourierOrderService;
use App\Support\OrderSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourierController extends Controller
{
    public function __construct(private readonly CourierOrderService $courierOrderService) {}

    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'is_online' => ['required', 'boolean'],
        ]);

        $profile = CourierProfile::where('user_id', $request->user()->id)->firstOrFail();
        if ($profile->verification_status === CourierProfile::STATUS_SUSPENDED) {
            throw new DomainException('Akun mitra kurir sedang ditangguhkan.', 403, 'COURIER_SUSPENDED');
        }
        if ($profile->verification_status !== CourierProfile::STATUS_ACTIVE) {
            throw new DomainException('Akun mitra kurir belum diverifikasi Admin.', 403, 'COURIER_NOT_VERIFIED');
        }

        $profile->is_online = (bool) $validated['is_online'];
        $profile->save();

        return response()->json([
            'success' => true,
            'message' => $profile->is_online ? 'Status diubah ke Online Siap Narik.' : 'Status diubah ke Offline.',
            'data' => [
                'is_online' => $profile->is_online,
            ],
        ]);
    }

    public function pool(Request $request): JsonResponse
    {
        $profile = CourierProfile::where('user_id', $request->user()->id)->firstOrFail();
        if ($profile->verification_status !== CourierProfile::STATUS_ACTIVE) {
            throw new DomainException('Akun Anda belum terverifikasi untuk melihat Bursa Order.', 403, 'COURIER_NOT_VERIFIED');
        }

        $query = Order::with(['originZone', 'destinationZone', 'items'])
            ->where('status', 'menunggu_kurir')
            ->whereNull('courier_id')
            ->orderByDesc('created_at');

        if ($service = $request->query('service_type')) {
            $query->where('service_type', $service);
        }

        if ($zoneId = $request->query('zone_id')) {
            $query->where('origin_zone_id', (int) $zoneId);
        }

        $paginated = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar Bursa Order kota tersedia.',
            'data' => $paginated->getCollection()->map(fn (Order $o) => OrderSerializer::courierPoolOrder($o))->values()->all(),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function orders(Request $request): JsonResponse
    {
        $query = Order::with(['originZone', 'destinationZone', 'customer', 'items', 'statusLogs'])
            ->where('courier_id', $request->user()->id)
            ->orderByDesc('updated_at');

        $group = $request->query('status_group', 'active');
        if ($group === 'active') {
            $query->whereIn('status', ['menuju_jemput', 'belanja_diambil', 'dalam_pengantaran']);
        } elseif ($group === 'history') {
            $query->whereIn('status', ['selesai', 'dibatalkan']);
        }

        $paginated = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Daftar order mitra kurir.',
            'data' => $paginated->getCollection()->map(fn (Order $o) => OrderSerializer::courierOrder($o))->values()->all(),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function show(Order $order): JsonResponse
    {
        Gate::authorize('courierOperate', $order);

        return response()->json([
            'success' => true,
            'message' => 'Detail order mitra kurir.',
            'data' => OrderSerializer::courierOrder($order),
        ]);
    }

    public function take(Request $request, int $id): JsonResponse
    {
        $order = $this->courierOrderService->takeOrder($id, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil diambil! Segera menuju lokasi penjemputan.',
            'data' => OrderSerializer::courierOrder($order),
        ]);
    }

    public function pickup(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('courierOperate', $order);
        $validated = $request->validate([
            'proof_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $this->courierOrderService->markPickup(
            $order,
            $request->user(),
            $request->file('proof_photo'),
            $validated['note'] ?? null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Status diperbarui ke Belanja / Barang Diambil.',
            'data' => OrderSerializer::courierOrder($updated),
        ]);
    }

    public function transit(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('courierOperate', $order);
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $this->courierOrderService->markInTransit(
            $order,
            $request->user(),
            $validated['note'] ?? null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Status diperbarui ke Dalam Pengantaran.',
            'data' => OrderSerializer::courierOrder($updated),
        ]);
    }

    public function complete(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('courierOperate', $order);
        $validated = $request->validate([
            'handover_pin' => ['required', 'string', 'digits:4'],
            'delivery_proof_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $completed = $this->courierOrderService->completeOrder(
            $order,
            $request->user(),
            $validated['handover_pin'],
            $request->file('delivery_proof_photo'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Order selesai! Komisi & dompet berhasil diperbarui.',
            'data' => OrderSerializer::courierOrder($completed),
        ]);
    }
}
