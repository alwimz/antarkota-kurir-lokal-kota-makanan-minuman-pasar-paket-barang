<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourierProfile;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $todayServiceRows = Order::query()
            ->whereDate('created_at', $today)
            ->selectRaw('service_type, COUNT(*) as total')
            ->groupBy('service_type')
            ->pluck('total', 'service_type');

        $serviceCounts = collect(Order::SERVICES)->mapWithKeys(fn ($label, $key) => [
            $key => (int) ($todayServiceRows->get($key) ?? 0),
        ])->all();
        $todayTotalOrders = (int) $todayServiceRows->sum();

        $ongoingCount = Order::whereIn('status', ['menuju_jemput', 'belanja_diambil', 'dalam_pengantaran'])->count();
        $completedToday = Order::where('status', 'selesai')->whereDate('completed_at', $today)->count();

        $omzetToday = (int) Order::where('status', '!=', 'dibatalkan')
            ->whereDate('created_at', $today)
            ->sum('delivery_fee_total_idr');

        $commissionToday = (int) Order::where('status', 'selesai')
            ->whereDate('completed_at', $today)
            ->sum('platform_commission_idr');

        $activeCodTalangan = (int) Order::whereIn('payment_method', ['cod_penerima', 'tunai_penjemput'])
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->sum('grand_total_idr');

        $onlineCouriers = CourierProfile::where('verification_status', CourierProfile::STATUS_ACTIVE)
            ->where('is_online', true)
            ->count();

        $sevenDaysAgo = now()->subDays(6)->startOfDay();
        $recentOrders = Order::where('created_at', '>=', $sevenDaysAgo)
            ->where('status', '!=', 'dibatalkan')
            ->get(['created_at', 'delivery_fee_total_idr']);

        $chartDays = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $dayRows = $recentOrders->filter(fn (Order $o) => $o->created_at?->format('Y-m-d') === $key);
            $chartDays[] = [
                'label' => $date->format('d/m'),
                'orders' => $dayRows->count(),
                'revenue' => (int) $dayRows->sum('delivery_fee_total_idr'),
            ];
        }

        $urgentOrders = Order::with(['originZone:id,name', 'destinationZone:id,name', 'customer:id,name'])
            ->where('status', 'menunggu_kurir')
            ->where('created_at', '<=', now()->subMinutes(5))
            ->orderBy('created_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'todayTotalOrders' => $todayTotalOrders,
            'serviceCounts' => $serviceCounts,
            'ongoingCount' => $ongoingCount,
            'completedToday' => $completedToday,
            'omzetToday' => $omzetToday,
            'commissionToday' => $commissionToday,
            'activeCodTalangan' => $activeCodTalangan,
            'onlineCouriers' => $onlineCouriers,
            'chartDays' => $chartDays,
            'urgentOrders' => $urgentOrders,
        ]);
    }
}
