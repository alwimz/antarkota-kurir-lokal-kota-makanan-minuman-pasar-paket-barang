<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\OrderSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CustomerOrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Order::with(['originZone', 'destinationZone', 'courier.courierProfile', 'items', 'statusLogs', 'review'])
            ->where('customer_id', $user->id)
            ->orderByDesc('created_at');

        $group = $request->query('status_group');
        if ($group === 'ongoing') {
            $query->whereNotIn('status', ['selesai', 'dibatalkan']);
        } elseif ($group === 'past') {
            $query->whereIn('status', ['selesai', 'dibatalkan']);
        }

        if ($service = $request->query('service_type')) {
            $query->where('service_type', $service);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('resi_number', 'like', "%{$escaped}%")
                    ->orWhere('merchant_name', 'like', "%{$escaped}%")
                    ->orWhere('recipient_name', 'like', "%{$escaped}%");
            });
        }

        $paginated = $query->paginate(15);
        $monthlyCount = Order::where('customer_id', $user->id)
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan Anda.',
            'data' => $paginated->getCollection()->map(fn (Order $o) => OrderSerializer::customerOrder($o))->values()->all(),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'monthly_orders' => $monthlyCount,
            ],
        ]);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $idempotencyKey = $request->header('Idempotency-Key') ?: $request->input('idempotency_key');
        $order = $this->orderService->createOrder($request->user(), $request->validated(), $idempotencyKey);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat! Mencari mitra kurir terdekat.',
            'data' => OrderSerializer::customerOrder($order),
        ], 201);
    }

    public function show(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan.',
            'data' => OrderSerializer::customerOrder($order),
        ]);
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('cancel', $order);
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $cancelled = $this->orderService->cancelOrder(
            $order,
            $request->user(),
            $validated['reason'] ?? 'Dibatalkan oleh pelanggan.',
        );

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan.',
            'data' => OrderSerializer::customerOrder($cancelled),
        ]);
    }

    public function review(ReviewOrderRequest $request, Order $order): JsonResponse
    {
        Gate::authorize('review', $order);
        $validated = $request->validated();

        $review = $this->orderService->submitReview(
            $order,
            $request->user(),
            (int) $validated['rating'],
            $validated['comment'] ?? null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih! Ulasan Anda telah tersimpan.',
            'data' => $review,
        ], 201);
    }
}
