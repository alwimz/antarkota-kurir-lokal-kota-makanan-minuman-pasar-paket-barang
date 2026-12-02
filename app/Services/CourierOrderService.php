<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\CitySetting;
use App\Models\CodReconciliation;
use App\Models\CourierProfile;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class CourierOrderService
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    /**
     * Atomically lock and assign an available pool order to a verified courier.
     */
    public function takeOrder(int $orderId, User $courier): Order
    {
        $settings = CitySetting::current();

        return DB::transaction(function () use ($orderId, $courier, $settings): Order {
            $profile = CourierProfile::where('user_id', $courier->id)->lockForUpdate()->first();
            $this->assertCourierEligible($profile);

            $order = Order::where('id', $orderId)->lockForUpdate()->first();
            if (! $order) {
                throw new DomainException('Order tidak ditemukan.', 404, 'ORDER_NOT_FOUND');
            }

            if ($order->status !== 'menunggu_kurir' || $order->courier_id !== null) {
                throw new DomainException(
                    'Order sudah diambil oleh mitra kurir lain.',
                    409,
                    'ORDER_ALREADY_TAKEN',
                );
            }

            if ($profile->deposit_balance_idr < $settings->min_courier_deposit_idr) {
                throw new DomainException(
                    'Saldo deposit minimal Rp '.number_format($settings->min_courier_deposit_idr, 0, ',', '.').' untuk mengambil order. Silakan ajukan Top-Up.',
                    422,
                    'INSUFFICIENT_DEPOSIT',
                );
            }

            $order->courier_id = $courier->id;
            $order->status = 'menuju_jemput';
            $order->accepted_at = now();
            $order->save();

            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $courier->id,
                'from_status' => 'menunggu_kurir',
                'to_status' => 'menuju_jemput',
                'note' => 'Mitra kurir '.$courier->name.' mengambil order dan menuju lokasi penjemputan.',
            ]);

            return $order->fresh(['items', 'originZone', 'destinationZone', 'statusLogs', 'customer']);
        });
    }

    /**
     * Advance order from menuju_jemput -> belanja_diambil with optional proof photo.
     */
    public function markPickup(Order $order, User $courier, ?UploadedFile $photo, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $courier, $photo, $note): Order {
            $profile = CourierProfile::where('user_id', $courier->id)->lockForUpdate()->first();
            $this->assertCourierVerified($profile);

            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($locked->courier_id !== $courier->id) {
                throw new DomainException('Anda tidak berhak mengubah order ini.', 403, 'FORBIDDEN_ORDER');
            }

            if ($locked->status !== 'menuju_jemput') {
                throw new DomainException('Status order tidak valid untuk tahap ambil barang/belanja.', 409, 'INVALID_STATUS_TRANSITION');
            }

            $photoPath = $photo ? $this->imageUploadService->storeSanitizedImage($photo, 'proofs/pickup') : null;

            try {
                $locked->status = 'belanja_diambil';
                $locked->picked_up_at = now();
                if ($photoPath !== null) {
                    $locked->pickup_proof_photo = $photoPath;
                }
                $locked->save();

                OrderStatusLog::create([
                    'order_id' => $locked->id,
                    'actor_id' => $courier->id,
                    'from_status' => 'menuju_jemput',
                    'to_status' => 'belanja_diambil',
                    'note' => $note ?: 'Belanja / paket sudah diambil oleh mitra kurir.',
                ]);
            } catch (\Throwable $e) {
                if ($photoPath !== null) {
                    Storage::disk('public')->delete($photoPath);
                }

                throw $e;
            }

            return $locked->fresh(['items', 'originZone', 'destinationZone', 'statusLogs']);
        });
    }

    /**
     * Advance order from belanja_diambil -> dalam_pengantaran.
     */
    public function markInTransit(Order $order, User $courier, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $courier, $note): Order {
            $profile = CourierProfile::where('user_id', $courier->id)->lockForUpdate()->first();
            $this->assertCourierVerified($profile);

            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($locked->courier_id !== $courier->id) {
                throw new DomainException('Anda tidak berhak mengubah order ini.', 403, 'FORBIDDEN_ORDER');
            }

            if ($locked->status !== 'belanja_diambil') {
                throw new DomainException('Status order harus Belanja / Diambil sebelum memulai pengantaran.', 409, 'INVALID_STATUS_TRANSITION');
            }

            $locked->status = 'dalam_pengantaran';
            $locked->in_transit_at = now();
            $locked->save();

            OrderStatusLog::create([
                'order_id' => $locked->id,
                'actor_id' => $courier->id,
                'from_status' => 'belanja_diambil',
                'to_status' => 'dalam_pengantaran',
                'note' => $note ?: 'Kurir sedang dalam perjalanan menuju alamat penerima.',
            ]);

            return $locked->fresh(['items', 'originZone', 'destinationZone', 'statusLogs']);
        });
    }

    /**
     * Verify 4-digit handover PIN, complete order, and settle courier wallet atomically.
     */
    public function completeOrder(Order $order, User $courier, string $pin, ?UploadedFile $photo = null): Order
    {
        $rateLimitKey = 'handover-pin:'.$courier->id.':'.$order->id;

        try {
            return DB::transaction(function () use ($order, $courier, $pin, $photo, $rateLimitKey): Order {
                $profile = CourierProfile::where('user_id', $courier->id)->lockForUpdate()->first();
                $this->assertCourierVerified($profile);

                $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
                if ($locked->courier_id !== $courier->id) {
                    throw new DomainException('Anda tidak berhak menyelesaikan order ini.', 403, 'FORBIDDEN_ORDER');
                }

                if ($locked->status !== 'dalam_pengantaran') {
                    throw new DomainException('Order harus dalam status pengantaran untuk verifikasi PIN.', 409, 'INVALID_STATUS_TRANSITION');
                }

                if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
                    $retryAfter = RateLimiter::availableIn($rateLimitKey);
                    Log::warning('Percobaan verifikasi PIN serah terima melebihi batas.', [
                        'order_id' => $locked->id,
                        'resi_number' => $locked->resi_number,
                        'courier_id' => $courier->id,
                        'retry_after_seconds' => $retryAfter,
                    ]);

                    throw new DomainException(
                        'Terlalu banyak percobaan PIN salah. Silakan tunggu '.$retryAfter.' detik sebelum mencoba lagi.',
                        429,
                        'PIN_ATTEMPTS_EXCEEDED',
                    );
                }

                if (trim($pin) !== $locked->handover_pin) {
                    throw new DomainException(
                        'PIN 4-digit serah terima tidak sesuai. Periksa kembali dengan penerima.',
                        422,
                        'INVALID_HANDOVER_PIN',
                        ['handover_pin' => ['PIN 4-digit serah terima salah.']],
                    );
                }

                RateLimiter::clear($rateLimitKey);

                $photoPath = $photo ? $this->imageUploadService->storeSanitizedImage($photo, 'proofs/delivery') : null;

                try {
                    $locked->status = 'selesai';
                    $locked->completed_at = now();
                    if ($photoPath !== null) {
                        $locked->delivery_proof_photo = $photoPath;
                    }
                    $locked->save();

                    $profile->completed_orders_count = $profile->completed_orders_count + 1;
                    $this->settleWalletForCompletedOrder($locked, $profile);
                    $profile->save();

                    OrderStatusLog::create([
                        'order_id' => $locked->id,
                        'actor_id' => $courier->id,
                        'from_status' => 'dalam_pengantaran',
                        'to_status' => 'selesai',
                        'note' => 'Pesanan diserahkan dan diverifikasi menggunakan PIN 4-digit.',
                    ]);
                } catch (\Throwable $e) {
                    if ($photoPath !== null) {
                        Storage::disk('public')->delete($photoPath);
                    }

                    throw $e;
                }

                return $locked->fresh(['items', 'originZone', 'destinationZone', 'statusLogs']);
            });
        } catch (DomainException $e) {
            if ($e->errorCode === 'INVALID_HANDOVER_PIN') {
                $attempts = RateLimiter::hit($rateLimitKey, 900);
                Log::warning('Percobaan verifikasi PIN serah terima gagal.', [
                    'order_id' => $order->id,
                    'resi_number' => $order->resi_number,
                    'courier_id' => $courier->id,
                    'attempts' => $attempts,
                ]);
            }

            throw $e;
        }
    }

    private function assertCourierVerified(?CourierProfile $profile): void
    {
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

        if ($profile->verification_status !== CourierProfile::STATUS_ACTIVE) {
            throw new DomainException(
                'Akun mitra kurir Anda belum diverifikasi Admin Kota.',
                403,
                'COURIER_NOT_VERIFIED',
            );
        }
    }

    private function assertCourierEligible(?CourierProfile $profile): void
    {
        $this->assertCourierVerified($profile);

        if (! $profile->is_online) {
            throw new DomainException(
                'Aktifkan status Online Siap Narik terlebih dahulu untuk mengambil order.',
                403,
                'COURIER_OFFLINE',
            );
        }
    }

    private function settleWalletForCompletedOrder(Order $order, CourierProfile $profile): void
    {
        if (in_array($order->payment_method, ['tunai_penjemput', 'cod_penerima'], true)) {
            $commission = $order->platform_commission_idr;
            if ($commission > 0) {
                $before = $profile->deposit_balance_idr;
                $after = $before - $commission;
                $profile->deposit_balance_idr = $after;

                WalletTransaction::create([
                    'courier_user_id' => $profile->user_id,
                    'order_id' => $order->id,
                    'type' => 'commission_deduction',
                    'amount_idr' => -$commission,
                    'balance_before_idr' => $before,
                    'balance_after_idr' => $after,
                    'description' => 'Potongan komisi platform order '.$order->resi_number,
                ]);
            }

            CodReconciliation::create([
                'order_id' => $order->id,
                'courier_user_id' => $profile->user_id,
                'payment_method' => $order->payment_method,
                'cash_collected_idr' => $order->grand_total_idr,
                'platform_commission_idr' => $order->platform_commission_idr,
            ]);

            return;
        }

        // saldo_transfer: credit courier net earning + talangan reimbursement
        if ($order->courier_net_earning_idr > 0) {
            $before = $profile->deposit_balance_idr;
            $after = $before + $order->courier_net_earning_idr;
            $profile->deposit_balance_idr = $after;

            WalletTransaction::create([
                'courier_user_id' => $profile->user_id,
                'order_id' => $order->id,
                'type' => 'order_earning',
                'amount_idr' => $order->courier_net_earning_idr,
                'balance_before_idr' => $before,
                'balance_after_idr' => $after,
                'description' => 'Pendapatan bersih ongkir order '.$order->resi_number,
            ]);
        }

        if ($order->estimated_item_cost_idr > 0) {
            $before = $profile->deposit_balance_idr;
            $after = $before + $order->estimated_item_cost_idr;
            $profile->deposit_balance_idr = $after;

            WalletTransaction::create([
                'courier_user_id' => $profile->user_id,
                'order_id' => $order->id,
                'type' => 'talangan_reimbursement',
                'amount_idr' => $order->estimated_item_cost_idr,
                'balance_before_idr' => $before,
                'balance_after_idr' => $after,
                'description' => 'Penggantian talangan belanja order '.$order->resi_number,
            ]);
        }
    }
}
