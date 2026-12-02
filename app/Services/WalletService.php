<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\CodReconciliation;
use App\Models\CourierProfile;
use App\Models\TopupRequest;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\WithdrawRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    public function submitTopup(User $courier, int $amountIdr, string $bankSender, UploadedFile $proof): TopupRequest
    {
        $path = $this->imageUploadService->storeSanitizedImage($proof, 'topups');

        return TopupRequest::create([
            'courier_user_id' => $courier->id,
            'amount_idr' => $amountIdr,
            'bank_sender' => $bankSender,
            'proof_image_path' => $path,
        ]);
    }

    public function approveTopup(int $topupId, User $admin, ?string $note = null): TopupRequest
    {
        return DB::transaction(function () use ($topupId, $admin, $note): TopupRequest {
            $topup = TopupRequest::where('id', $topupId)->lockForUpdate()->firstOrFail();
            if ($topup->status !== TopupRequest::STATUS_PENDING) {
                throw new DomainException('Pengajuan Top-Up sudah diproses sebelumnya.', 409, 'ALREADY_PROCESSED');
            }

            $profile = CourierProfile::where('user_id', $topup->courier_user_id)->lockForUpdate()->firstOrFail();
            $before = $profile->deposit_balance_idr;
            $after = $before + $topup->amount_idr;
            $profile->deposit_balance_idr = $after;
            $profile->save();

            $topup->status = TopupRequest::STATUS_APPROVED;
            $topup->admin_note = $note;
            $topup->reviewed_by = $admin->id;
            $topup->reviewed_at = now();
            $topup->save();

            WalletTransaction::create([
                'courier_user_id' => $topup->courier_user_id,
                'type' => 'topup',
                'amount_idr' => $topup->amount_idr,
                'balance_before_idr' => $before,
                'balance_after_idr' => $after,
                'description' => 'Top-Up saldo deposit disetujui (#TU-'.$topup->id.')',
            ]);

            return $topup;
        });
    }

    public function rejectTopup(int $topupId, User $admin, string $reason): TopupRequest
    {
        return DB::transaction(function () use ($topupId, $admin, $reason): TopupRequest {
            $topup = TopupRequest::where('id', $topupId)->lockForUpdate()->firstOrFail();
            if ($topup->status !== TopupRequest::STATUS_PENDING) {
                throw new DomainException('Pengajuan Top-Up sudah diproses sebelumnya.', 409, 'ALREADY_PROCESSED');
            }

            $topup->status = TopupRequest::STATUS_REJECTED;
            $topup->admin_note = $reason;
            $topup->reviewed_by = $admin->id;
            $topup->reviewed_at = now();
            $topup->save();

            return $topup;
        });
    }

    /**
     * Hold balance immediately inside DB::transaction to prevent double-withdraw or negative balance.
     *
     * @param  array<string, mixed>  $data
     */
    public function submitWithdraw(User $courier, array $data): WithdrawRequest
    {
        return DB::transaction(function () use ($courier, $data): WithdrawRequest {
            $profile = CourierProfile::where('user_id', $courier->id)->lockForUpdate()->firstOrFail();
            $amount = (int) $data['amount_idr'];

            if ($profile->deposit_balance_idr < $amount) {
                throw new DomainException(
                    'Saldo deposit tidak mencukupi untuk penarikan ini.',
                    422,
                    'INSUFFICIENT_BALANCE',
                    ['amount_idr' => ['Saldo deposit tersedia tidak mencukupi.']],
                );
            }

            $before = $profile->deposit_balance_idr;
            $after = $before - $amount;
            $profile->deposit_balance_idr = $after;
            $profile->save();

            $withdraw = WithdrawRequest::create([
                'courier_user_id' => $courier->id,
                'amount_idr' => $amount,
                'bank_name' => $data['bank_name'],
                'account_number' => $data['account_number'],
                'account_holder' => $data['account_holder'],
            ]);

            WalletTransaction::create([
                'courier_user_id' => $courier->id,
                'type' => 'withdraw_hold',
                'amount_idr' => -$amount,
                'balance_before_idr' => $before,
                'balance_after_idr' => $after,
                'description' => 'Penahanan saldo untuk pengajuan Withdraw (#WD-'.$withdraw->id.')',
            ]);

            return $withdraw;
        });
    }

    public function approveWithdraw(int $withdrawId, User $admin, string $transferRef, ?string $note = null): WithdrawRequest
    {
        return DB::transaction(function () use ($withdrawId, $admin, $transferRef, $note): WithdrawRequest {
            $withdraw = WithdrawRequest::where('id', $withdrawId)->lockForUpdate()->firstOrFail();
            if ($withdraw->status !== WithdrawRequest::STATUS_PENDING) {
                throw new DomainException('Pengajuan Withdraw sudah diproses sebelumnya.', 409, 'ALREADY_PROCESSED');
            }

            $withdraw->status = WithdrawRequest::STATUS_APPROVED;
            $withdraw->transfer_reference = $transferRef;
            $withdraw->admin_note = $note;
            $withdraw->reviewed_by = $admin->id;
            $withdraw->reviewed_at = now();
            $withdraw->save();

            return $withdraw;
        });
    }

    public function rejectWithdraw(int $withdrawId, User $admin, string $reason): WithdrawRequest
    {
        return DB::transaction(function () use ($withdrawId, $admin, $reason): WithdrawRequest {
            $withdraw = WithdrawRequest::where('id', $withdrawId)->lockForUpdate()->firstOrFail();
            if ($withdraw->status !== WithdrawRequest::STATUS_PENDING) {
                throw new DomainException('Pengajuan Withdraw sudah diproses sebelumnya.', 409, 'ALREADY_PROCESSED');
            }

            $profile = CourierProfile::where('user_id', $withdraw->courier_user_id)->lockForUpdate()->firstOrFail();
            $before = $profile->deposit_balance_idr;
            $after = $before + $withdraw->amount_idr;
            $profile->deposit_balance_idr = $after;
            $profile->save();

            $withdraw->status = WithdrawRequest::STATUS_REJECTED;
            $withdraw->admin_note = $reason;
            $withdraw->reviewed_by = $admin->id;
            $withdraw->reviewed_at = now();
            $withdraw->save();

            WalletTransaction::create([
                'courier_user_id' => $withdraw->courier_user_id,
                'type' => 'withdraw_refund',
                'amount_idr' => $withdraw->amount_idr,
                'balance_before_idr' => $before,
                'balance_after_idr' => $after,
                'description' => 'Pengembalian saldo Withdraw ditolak (#WD-'.$withdraw->id.')',
            ]);

            return $withdraw;
        });
    }

    public function reconcileCod(int $codId, User $admin): CodReconciliation
    {
        return DB::transaction(function () use ($codId, $admin): CodReconciliation {
            $cod = CodReconciliation::where('id', $codId)->lockForUpdate()->firstOrFail();
            if ($cod->status === CodReconciliation::STATUS_RECONCILED) {
                throw new DomainException('Setoran COD ini sudah direkonsiliasi sebelumnya.', 409, 'ALREADY_RECONCILED');
            }

            $cod->status = CodReconciliation::STATUS_RECONCILED;
            $cod->reconciled_by = $admin->id;
            $cod->reconciled_at = now();
            $cod->save();

            return $cod;
        });
    }
}
