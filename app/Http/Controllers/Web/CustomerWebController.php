<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\CitySetting;
use App\Models\Order;
use App\Models\OrderMessage;
use App\Models\Zone;
use App\Services\OrderService;
use App\Support\OrderSerializer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerWebController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function createOrder(Request $request): View
    {
        $zones = Zone::where('is_active', true)->orderBy('name')->limit(100)->get();
        $addresses = $request->user()->addresses()->with('zone')->orderByDesc('is_default')->limit(20)->get();

        return view('customer.create-order', [
            'zones' => $zones,
            'addresses' => $addresses,
            'settings' => CitySetting::current(),
            'prefillService' => $request->query('service', 'makanan'),
            'prefillOrigin' => (int) $request->query('origin', $zones->first()?->id ?? 1),
            'prefillDest' => (int) $request->query('dest', $zones->skip(1)->first()?->id ?? 1),
            'prefillMerchant' => (string) $request->query('merchant', ''),
            'idempotencyKey' => Str::uuid()->toString(),
        ]);
    }

    public function storeOrder(StoreOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->validated(),
            $request->input('idempotency_key'),
        );

        return redirect()->route('customer.orders.show', $order->resi_number)
            ->with('success', 'Pesanan '.$order->resi_number.' berhasil dibuat! Simpan PIN 4-digit untuk serah terima.');
    }

    public function orders(Request $request): View
    {
        $query = Order::with(['originZone', 'destinationZone', 'courier'])->orderByDesc('created_at');
        if (! $request->user()->isAdmin()) {
            $query->where('customer_id', $request->user()->id);
        }
        $orders = $query->paginate(15);

        $baseCountQuery = Order::query();
        if (! $request->user()->isAdmin()) {
            $baseCountQuery->where('customer_id', $request->user()->id);
        }

        return view('customer.orders', [
            'orders' => $orders,
            'ongoingCount' => (clone $baseCountQuery)->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
            'completedCount' => (clone $baseCountQuery)->where('status', 'selesai')->count(),
        ]);
    }

    public function showOrder(string $resi): View
    {
        $order = Order::with(['originZone', 'destinationZone', 'courier.courierProfile', 'items', 'statusLogs', 'review', 'messages.sender'])
            ->where('resi_number', strtoupper(trim($resi)))
            ->firstOrFail();

        Gate::authorize('view', $order);

        return view('customer.order-detail', [
            'order' => $order,
            'serialized' => OrderSerializer::customerOrder($order),
        ]);
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $this->orderService->cancelOrder($order, $request->user(), $validated['reason'] ?? 'Dibatalkan oleh pelanggan.');

        return redirect()->route('customer.orders.show', $order->resi_number)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function reviewOrder(ReviewOrderRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('review', $order);
        $validated = $request->validated();

        $this->orderService->submitReview($order, $request->user(), (int) $validated['rating'], $validated['comment'] ?? null);

        return redirect()->route('customer.orders.show', $order->resi_number)
            ->with('success', 'Terima kasih! Ulasan Anda sudah tersimpan.');
    }

    public function sendMessage(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('chat', $order);
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'sender_id' => $request->user()->id,
            'message' => trim($validated['message']),
        ]);

        return redirect()->route('customer.orders.show', $order->resi_number)
            ->with('success', 'Pesan terkirim ke mitra kurir.');
    }
}
