<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\DomainException;
use App\Http\Controllers\Controller;
use App\Http\Requests\TopupRequestStoreRequest;
use App\Http\Requests\WithdrawRequestStoreRequest;
use App\Models\CitySetting;
use App\Models\CourierProfile;
use App\Models\User;
use App\Services\WalletService;
use App\Support\OrderSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourierWalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $profile = CourierProfile::where('user_id', $user->id)->firstOrFail();
        $settings = CitySetting::current();

        $pendingCod = (int) $user->codReconciliations()->where('status', 'pending')->sum('cash_collected_idr');
        $todayEarning = (int) $user->courierOrders()
            ->where('status', 'selesai')
            ->whereDate('completed_at', today())
            ->sum('courier_net_earning_idr');

        $transactions = $user->walletTransactions()->orderByDesc('id')->paginate(15, ['*'], 'tx_page');
        $topups = $user->topupRequests()->orderByDesc('id')->limit(20)->get()->map(fn ($t) => [
            'id' => $t->id,
            'amount_idr' => $t->amount_idr,
            'bank_sender' => $t->bank_sender,
            'proof_image_url' => OrderSerializer::publicStorageUrl($t->proof_image_path),
            'status' => $t->status,
            'admin_note' => $t->admin_note,
            'created_at' => $t->created_at?->toIso8601String(),
        ])->values()->all();

        $withdraws = $user->withdrawRequests()->orderByDesc('id')->limit(20)->get()->map(fn ($w) => [
            'id' => $w->id,
            'amount_idr' => $w->amount_idr,
            'bank_name' => $w->bank_name,
            'account_number' => $w->account_number,
            'account_holder' => $w->account_holder,
            'status' => $w->status,
            'transfer_reference' => $w->transfer_reference,
            'admin_note' => $w->admin_note,
            'created_at' => $w->created_at?->toIso8601String(),
        ])->values()->all();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan dompet mitra kurir.',
            'data' => [
                'deposit_balance_idr' => $profile->deposit_balance_idr,
                'min_courier_deposit_idr' => $settings->min_courier_deposit_idr,
                'pending_cod_idr' => $pendingCod,
                'today_earning_idr' => $todayEarning,
                'transactions' => $transactions->items(),
                'topups' => $topups,
                'withdraws' => $withdraws,
            ],
        ]);
    }

    public function storeTopup(TopupRequestStoreRequest $request): JsonResponse
    {
        $user = $request->user();
        $this->assertCourierCanTopup($user);

        $validated = $request->validated();
        $topup = $this->walletService->submitTopup(
            $user,
            (int) $validated['amount_idr'],
            $validated['bank_sender'],
            $request->file('proof_image'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Top-Up berhasil dikirim dan menunggu verifikasi Admin.',
            'data' => $topup,
        ], 201);
    }

    public function storeWithdraw(WithdrawRequestStoreRequest $request): JsonResponse
    {
        $withdraw = $this->walletService->submitWithdraw($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan Withdraw berhasil dikirim. Saldo telah ditahan hingga proses transfer selesai.',
            'data' => $withdraw,
        ], 201);
    }

    private function assertCourierCanTopup(User $user): void
    {
        $profile = CourierProfile::where('user_id', $user->id)->first();
        if (! $profile) {
            throw new DomainException('Profil mitra kurir tidak ditemukan.', 403, 'COURIER_PROFILE_MISSING');
        }

        if ($profile->verification_status === CourierProfile::STATUS_SUSPENDED) {
            throw new DomainException(
                'Akun mitra kurir Anda sedang ditangguhkan: '.($profile->rejection_reason ?: 'Hubungi Admin Kota.'),
                403,
                'COURIER_SUSPENDED',
            );
        }

        if ($profile->verification_status === CourierProfile::STATUS_REJECTED) {
            throw new DomainException(
                'Pendaftaran mitra kurir Anda ditolak: '.($profile->rejection_reason ?: 'Hubungi Admin Kota.'),
                403,
                'COURIER_REJECTED',
            );
        }
    }
}
