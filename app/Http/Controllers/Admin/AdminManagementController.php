<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CitySetting;
use App\Models\CodReconciliation;
use App\Models\CourierProfile;
use App\Models\PromoCode;
use App\Models\TopupRequest;
use App\Models\User;
use App\Models\WithdrawRequest;
use App\Models\Zone;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    // --- ZONES ---
    public function zones(Request $request): View
    {
        $query = Zone::query()->orderBy('name');
        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(fn ($q) => $q->where('name', 'like', "%{$escaped}%")->orWhere('subdistricts', 'like', "%{$escaped}%")->orWhere('code', 'like', "%{$escaped}%"));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        return view('admin.zones.index', [
            'zones' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function storeZone(Request $request): RedirectResponse
    {
        $data = $this->validateZone($request);
        Zone::create($data);

        return redirect()->route('admin.zones.index')->with('success', 'Zona kecamatan baru berhasil ditambahkan.');
    }

    public function updateZone(Request $request, Zone $zone): RedirectResponse
    {
        $data = $this->validateZone($request, $zone->id);
        $zone->update($data);

        return redirect()->route('admin.zones.index')->with('success', 'Data zona '.$zone->name.' berhasil diperbarui.');
    }

    public function toggleZone(Zone $zone): RedirectResponse
    {
        $zone->is_active = ! $zone->is_active;
        $zone->save();

        return redirect()->route('admin.zones.index')->with('success', 'Status zona '.$zone->name.' diubah.');
    }

    public function destroyZone(Zone $zone): RedirectResponse
    {
        if ($zone->originOrders()->exists() || $zone->destinationOrders()->exists() || $zone->couriers()->exists()) {
            return redirect()->route('admin.zones.index')
                ->withErrors(['zone' => 'Zona sudah dipakai oleh order/kurir. Nonaktifkan status zona saja agar riwayat tetap aman.']);
        }
        $zone->delete();

        return redirect()->route('admin.zones.index')->with('success', 'Zona berhasil dihapus.');
    }

    // --- COURIERS ---
    public function couriers(Request $request): View
    {
        $query = CourierProfile::with(['user', 'homeZone'])->orderByDesc('id');
        if ($status = $request->query('status')) {
            $query->where('verification_status', $status);
        }
        if ($zoneId = $request->query('zone_id')) {
            $query->where('home_zone_id', (int) $zoneId);
        }
        if ($request->filled('online')) {
            $query->where('is_online', $request->query('online') === '1');
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('vehicle_plate', 'like', "%{$escaped}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$escaped}%")->orWhere('phone', 'like', "%{$escaped}%"));
            });
        }

        return view('admin.couriers.index', [
            'couriers' => $query->paginate(15)->withQueryString(),
            'zones' => Zone::orderBy('name')->limit(100)->get(),
            'counts' => [
                'all' => CourierProfile::count(),
                'pending' => CourierProfile::where('verification_status', 'pending_verification')->count(),
                'active' => CourierProfile::where('verification_status', 'active')->count(),
                'suspended' => CourierProfile::where('verification_status', 'suspended')->count(),
            ],
            'filters' => $request->only(['status', 'zone_id', 'online', 'search']),
        ]);
    }

    public function approveCourier(CourierProfile $courierProfile): RedirectResponse
    {
        $courierProfile->verification_status = CourierProfile::STATUS_ACTIVE;
        $courierProfile->rejection_reason = null;
        $courierProfile->verified_at = now();
        $courierProfile->save();

        return redirect()->route('admin.couriers.index')->with('success', 'Mitra kurir disetujui dan siap menerima order.');
    }

    public function rejectCourier(Request $request, CourierProfile $courierProfile): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:255']]);
        $courierProfile->verification_status = CourierProfile::STATUS_REJECTED;
        $courierProfile->rejection_reason = $validated['reason'];
        $courierProfile->is_online = false;
        $courierProfile->save();

        return redirect()->route('admin.couriers.index')->with('success', 'Pendaftaran kurir ditolak.');
    }

    public function suspendCourier(Request $request, CourierProfile $courierProfile): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:255']]);
        DB::transaction(function () use ($courierProfile, $validated): void {
            $courierProfile->verification_status = CourierProfile::STATUS_SUSPENDED;
            $courierProfile->rejection_reason = $validated['reason'];
            $courierProfile->is_online = false;
            $courierProfile->save();
            $courierProfile->user?->tokens()->delete();
        });

        return redirect()->route('admin.couriers.index')->with('success', 'Mitra kurir ditangguhkan dan sesi aktif dicabut.');
    }

    public function activateCourier(CourierProfile $courierProfile): RedirectResponse
    {
        $courierProfile->verification_status = CourierProfile::STATUS_ACTIVE;
        $courierProfile->rejection_reason = null;
        $courierProfile->save();

        return redirect()->route('admin.couriers.index')->with('success', 'Mitra kurir diaktifkan kembali.');
    }

    // --- FINANCE ---
    public function finance(Request $request): View
    {
        $tab = in_array($request->query('tab'), ['topups', 'withdraws', 'cod'], true)
            ? (string) $request->query('tab')
            : 'topups';

        $search = trim((string) $request->query('search', ''));
        $escapedSearch = $search !== '' ? str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) : null;
        $status = (string) $request->query('status', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $topupQuery = TopupRequest::with('courier:id,name,phone');
        $withdrawQuery = WithdrawRequest::with('courier:id,name,phone');
        $codQuery = CodReconciliation::with(['courier:id,name', 'order:id,resi_number,completed_at']);

        if ($tab === 'topups') {
            if (in_array($status, [TopupRequest::STATUS_PENDING, TopupRequest::STATUS_APPROVED, TopupRequest::STATUS_REJECTED], true)) {
                $topupQuery->where('status', $status);
            }
            if ($escapedSearch !== null) {
                $topupQuery->where(function ($q) use ($escapedSearch): void {
                    $q->where('bank_sender', 'like', "%{$escapedSearch}%")
                        ->orWhereHas('courier', fn ($cq) => $cq->where('name', 'like', "%{$escapedSearch}%")->orWhere('phone', 'like', "%{$escapedSearch}%"));
                });
            }
            if ($dateFrom !== '') {
                $topupQuery->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo !== '') {
                $topupQuery->whereDate('created_at', '<=', $dateTo);
            }
        } elseif ($tab === 'withdraws') {
            if (in_array($status, [WithdrawRequest::STATUS_PENDING, WithdrawRequest::STATUS_APPROVED, WithdrawRequest::STATUS_REJECTED], true)) {
                $withdrawQuery->where('status', $status);
            }
            if ($escapedSearch !== null) {
                $withdrawQuery->where(function ($q) use ($escapedSearch): void {
                    $q->where('bank_name', 'like', "%{$escapedSearch}%")
                        ->orWhere('account_number', 'like', "%{$escapedSearch}%")
                        ->orWhere('account_holder', 'like', "%{$escapedSearch}%")
                        ->orWhere('transfer_reference', 'like', "%{$escapedSearch}%")
                        ->orWhereHas('courier', fn ($cq) => $cq->where('name', 'like', "%{$escapedSearch}%")->orWhere('phone', 'like', "%{$escapedSearch}%"));
                });
            }
            if ($dateFrom !== '') {
                $withdrawQuery->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo !== '') {
                $withdrawQuery->whereDate('created_at', '<=', $dateTo);
            }
        } else {
            if (in_array($status, [CodReconciliation::STATUS_PENDING, CodReconciliation::STATUS_RECONCILED], true)) {
                $codQuery->where('status', $status);
            }
            if ($escapedSearch !== null) {
                $codQuery->where(function ($q) use ($escapedSearch): void {
                    $q->whereHas('order', fn ($oq) => $oq->where('resi_number', 'like', "%{$escapedSearch}%"))
                        ->orWhereHas('courier', fn ($cq) => $cq->where('name', 'like', "%{$escapedSearch}%"));
                });
            }
            if ($dateFrom !== '') {
                $codQuery->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo !== '') {
                $codQuery->whereDate('created_at', '<=', $dateTo);
            }
        }

        $topups = $topupQuery
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'topup_page')
            ->withQueryString();

        $withdraws = $withdrawQuery
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'withdraw_page')
            ->withQueryString();

        $cods = $codQuery
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'cod_page')
            ->withQueryString();

        return view('admin.finance.index', [
            'tab' => $tab,
            'topups' => $topups,
            'withdraws' => $withdraws,
            'cods' => $cods,
            'filters' => $request->only(['tab', 'search', 'status', 'date_from', 'date_to']),
        ]);
    }

    public function approveTopup(Request $request, TopupRequest $topup): RedirectResponse
    {
        $this->walletService->approveTopup($topup->id, $request->user(), $request->input('note'));

        return redirect()->route('admin.finance.index', ['tab' => 'topups'])->with('success', 'Top-Up disetujui dan saldo kurir bertambah atomik.');
    }

    public function rejectTopup(Request $request, TopupRequest $topup): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:255']]);
        $this->walletService->rejectTopup($topup->id, $request->user(), $validated['reason']);

        return redirect()->route('admin.finance.index', ['tab' => 'topups'])->with('success', 'Top-Up ditolak.');
    }

    public function approveWithdraw(Request $request, WithdrawRequest $withdraw): RedirectResponse
    {
        $validated = $request->validate([
            'transfer_reference' => ['required', 'string', 'min:3', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        $this->walletService->approveWithdraw($withdraw->id, $request->user(), $validated['transfer_reference'], $validated['note'] ?? null);

        return redirect()->route('admin.finance.index', ['tab' => 'withdraws'])->with('success', 'Withdraw disetujui dan referensi transfer dicatat.');
    }

    public function rejectWithdraw(Request $request, WithdrawRequest $withdraw): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'min:3', 'max:255']]);
        $this->walletService->rejectWithdraw($withdraw->id, $request->user(), $validated['reason']);

        return redirect()->route('admin.finance.index', ['tab' => 'withdraws'])->with('success', 'Withdraw ditolak dan saldo kurir dikembalikan utuh.');
    }

    public function reconcileCod(Request $request, CodReconciliation $cod): RedirectResponse
    {
        $this->walletService->reconcileCod($cod->id, $request->user());

        return redirect()->route('admin.finance.index', ['tab' => 'cod'])->with('success', 'Setoran COD berhasil direkonsiliasi lunas.');
    }

    // --- PROMOS ---
    public function promos(Request $request): View
    {
        $query = PromoCode::query()->orderByDesc('id');
        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(fn ($q) => $q->where('code', 'like', "%{$escaped}%")->orWhere('title', 'like', "%{$escaped}%"));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('ends_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('starts_at', '<=', $dateTo);
        }

        return view('admin.promos.index', [
            'promos' => $query->paginate(15)->withQueryString(),
            'search' => $request->query('search', ''),
            'filters' => $request->only(['search', 'status', 'date_from', 'date_to']),
        ]);
    }

    public function storePromo(Request $request): RedirectResponse
    {
        $data = $this->validatePromo($request);
        PromoCode::create($data);

        return redirect()->route('admin.promos.index')->with('success', 'Kode promo berhasil dibuat.');
    }

    public function updatePromo(Request $request, PromoCode $promo): RedirectResponse
    {
        $data = $this->validatePromo($request, $promo->id);
        $promo->update($data);

        return redirect()->route('admin.promos.index')->with('success', 'Kode promo '.$promo->code.' berhasil diperbarui.');
    }

    public function togglePromo(PromoCode $promo): RedirectResponse
    {
        $promo->is_active = ! $promo->is_active;
        $promo->save();

        return redirect()->route('admin.promos.index')->with('success', 'Status promo '.$promo->code.' diperbarui.');
    }

    // --- CUSTOMERS ---
    public function customers(Request $request): View
    {
        $query = User::where('role', User::ROLE_CUSTOMER)
            ->withCount(['addresses', 'customerOrders'])
            ->withSum('customerOrders', 'delivery_fee_total_idr')
            ->orderByDesc('id');

        if ($search = trim((string) $request->query('search', ''))) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $query->where(fn ($q) => $q->where('name', 'like', "%{$escaped}%")->orWhere('email', 'like', "%{$escaped}%")->orWhere('phone', 'like', "%{$escaped}%"));
        }

        return view('admin.customers.index', [
            'customers' => $query->paginate(15)->withQueryString(),
            'search' => $request->query('search', ''),
        ]);
    }

    public function toggleCustomer(User $user): RedirectResponse
    {
        if (! $user->isCustomer()) {
            abort(404);
        }
        $user->is_active = ! $user->is_active;
        $user->save();
        if (! $user->is_active) {
            $user->tokens()->delete();
        }

        return redirect()->route('admin.customers.index')->with('success', 'Status akun pelanggan diperbarui.');
    }

    // --- SETTINGS ---
    public function settings(): View
    {
        return view('admin.settings.index', [
            'setting' => CitySetting::current(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'city_name' => ['required', 'string', 'min:2', 'max:100'],
            'platform_commission_percent' => ['required', 'numeric', 'min:1', 'max:50'],
            'jastip_fee_idr' => ['required', 'integer', 'min:0', 'max:50000'],
            'extra_weight_threshold_kg' => ['required', 'numeric', 'min:1', 'max:50'],
            'extra_weight_fare_per_kg_idr' => ['required', 'integer', 'min:0', 'max:50000'],
            'min_courier_deposit_idr' => ['required', 'integer', 'min:0', 'max:500000'],
            'support_whatsapp' => ['required', 'string', 'min:8', 'max:25'],
        ]);

        $setting = CitySetting::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            CitySetting::create($validated);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan operasional kota berhasil disimpan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateZone(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('zones', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:100'],
            'subdistricts' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'base_fare_idr' => ['required', 'integer', 'min:3000', 'max:100000'],
            'per_km_fare_idr' => ['required', 'integer', 'min:1000', 'max:50000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePromo(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:24', 'alpha_num', Rule::unique('promo_codes', 'code')->ignore($ignoreId)],
            'title' => ['required', 'string', 'max:120'],
            'discount_type' => ['required', Rule::in(['flat', 'percent'])],
            'discount_value' => ['required', 'integer', 'min:1'],
            'max_discount_idr' => ['nullable', 'integer', 'min:1000'],
            'min_order_idr' => ['required', 'integer', 'min:0'],
            'max_quota' => ['required', 'integer', 'min:1'],
            'per_user_limit' => ['required', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($validated['discount_type'] === 'percent' && $validated['discount_value'] > 100) {
            $validated['discount_value'] = 100;
        }
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}
