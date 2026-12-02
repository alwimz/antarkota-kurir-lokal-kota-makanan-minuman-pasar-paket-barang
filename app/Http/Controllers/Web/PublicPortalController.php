<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CitySetting;
use App\Models\Order;
use App\Models\OrderReview;
use App\Models\PromoCode;
use App\Models\Zone;
use App\Support\OrderSerializer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $zones = Zone::where('is_active', true)->orderBy('name')->limit(100)->get();
        $activePromo = PromoCode::where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->whereColumn('used_count', '<', 'max_quota')
            ->orderByDesc('id')
            ->first();

        $reviews = OrderReview::with(['customer:id,name', 'order:id,service_type,resi_number'])
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $featuredOrder = Order::with(['originZone', 'destinationZone', 'courier.courierProfile', 'statusLogs'])
            ->where('resi_number', 'AK-20261202-0001')
            ->first();

        return view('public.home', [
            'zones' => $zones,
            'activePromo' => $activePromo,
            'reviews' => $reviews,
            'featuredTrack' => $featuredOrder ? OrderSerializer::publicTrack($featuredOrder) : null,
            'settings' => CitySetting::current(),
        ]);
    }

    public function track(Request $request, ?string $resi = null): View
    {
        $queryResi = strtoupper(trim((string) ($resi ?? $request->query('resi', ''))));
        $trackData = null;
        $notFound = false;

        if ($queryResi !== '') {
            $order = Order::where('resi_number', $queryResi)->first();
            if ($order) {
                $trackData = OrderSerializer::publicTrack($order);
            } else {
                $notFound = true;
            }
        }

        $demoResis = Order::orderBy('id')->limit(3)->pluck('resi_number')->all();

        return view('public.track', [
            'queryResi' => $queryResi,
            'trackData' => $trackData,
            'notFound' => $notFound,
            'demoResis' => $demoResis,
        ]);
    }
}
