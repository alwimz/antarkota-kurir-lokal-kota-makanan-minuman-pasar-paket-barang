<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CitySetting;
use App\Models\Order;
use App\Models\User;
use App\Services\AdminDispatchService;
use App\Services\OrderService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly AdminDispatchService $dispatchService,
        private readonly OrderService $orderService,
    ) {}

    public function index(Request $request): View
    {
        $orders = $this->filteredQuery($request)->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => $request->only(['search', 'service_type', 'status', 'payment_method', 'date_from', 'date_to', 'sort']),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->limit(2000)->get();
        $filename = 'antarkota-orders-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Resi',
                'Layanan',
                'Status',
                'Pelanggan',
                'Kurir',
                'Zona Asal',
                'Zona Tujuan',
                'Metode Bayar',
                'Ongkir (IDR)',
                'Talangan (IDR)',
                'Grand Total (IDR)',
                'Komisi Kota (IDR)',
                'Catatan Pelanggan',
                'Waktu Dibuat',
            ]);

            foreach ($rows as $o) {
                fputcsv($out, [
                    AdminDispatchService::safeCsvCell($o->resi_number),
                    AdminDispatchService::safeCsvCell($o->serviceLabel()),
                    AdminDispatchService::safeCsvCell($o->statusLabel()),
                    AdminDispatchService::safeCsvCell($o->customer?->name),
                    AdminDispatchService::safeCsvCell($o->courier?->name ?? 'Belum Ditugaskan'),
                    AdminDispatchService::safeCsvCell($o->originZone?->name),
                    AdminDispatchService::safeCsvCell($o->destinationZone?->name),
                    AdminDispatchService::safeCsvCell($o->paymentLabel()),
                    $o->delivery_fee_total_idr,
                    $o->estimated_item_cost_idr,
                    $o->grand_total_idr,
                    $o->platform_commission_idr,
                    AdminDispatchService::safeCsvCell($o->customer_notes),
                    $o->created_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function show(Order $order): View
    {
        $order->load([
            'customer:id,name,phone,email',
            'courier.courierProfile.homeZone',
            'originZone',
            'destinationZone',
            'items',
            'statusLogs.actor:id,name',
            'messages.sender:id,name,role',
            'review',
        ]);

        $minDeposit = CitySetting::current()->min_courier_deposit_idr;
        $eligibleCouriers = User::with('courierProfile.homeZone')
            ->where('role', User::ROLE_COURIER)
            ->where('is_active', true)
            ->whereHas('courierProfile', fn ($q) => $q->where('verification_status', 'active'))
            ->limit(50)
            ->get();

        return view('admin.orders.show', [
            'order' => $order,
            'eligibleCouriers' => $eligibleCouriers,
            'minDeposit' => $minDeposit,
        ]);
    }

    public function assign(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier_user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $this->dispatchService->assignCourier($order->id, (int) $validated['courier_user_id'], $request->user());

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Kurir berhasil ditugaskan secara manual ke order '.$order->resi_number.'.');
    }

    public function unassign(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $this->dispatchService->unassignCourier($order->id, $request->user(), $validated['reason'] ?? 'Penugasan dilepas Admin Kota.');

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Penugasan kurir dilepas. Order kembali ke Bursa Kota.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $this->orderService->cancelOrder($order, $request->user(), $validated['reason']);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order dibatalkan dan kuota promo (jika ada) telah dipulihkan.');
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Order::with(['customer:id,name,phone', 'courier:id,name', 'originZone:id,name', 'destinationZone:id,name']);

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('resi_number', 'like', "%{$escaped}%")
                    ->orWhere('pickup_address', 'like', "%{$escaped}%")
                    ->orWhere('dropoff_address', 'like', "%{$escaped}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$escaped}%"))
                    ->orWhereHas('courier', fn ($kq) => $kq->where('name', 'like', "%{$escaped}%"));
            });
        }

        if ($svc = $request->query('service_type')) {
            $query->where('service_type', $svc);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($payment = $request->query('payment_method')) {
            $query->where('payment_method', $payment);
        }

        if ($from = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return match ($request->query('sort', 'newest')) {
            'oldest' => $query->orderBy('created_at'),
            'highest_total' => $query->orderByDesc('grand_total_idr'),
            default => $query->orderByDesc('created_at'),
        };
    }
}
