<?php

namespace App\Services;

use App\Exceptions\DomainException;
use App\Models\CitySetting;
use App\Models\CourierProfile;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDispatchService
{
    public function assignCourier(int $orderId, int $courierUserId, User $admin): Order
    {
        $settings = CitySetting::current();

        return DB::transaction(function () use ($orderId, $courierUserId, $admin, $settings): Order {
            $order = Order::where('id', $orderId)->lockForUpdate()->firstOrFail();
            if ($order->status !== 'menunggu_kurir') {
                throw new DomainException('Order hanya dapat ditugaskan saat status Menunggu Kurir.', 409, 'INVALID_DISPATCH_STATUS');
            }

            $profile = CourierProfile::where('user_id', $courierUserId)->lockForUpdate()->firstOrFail();
            if ($profile->verification_status !== CourierProfile::STATUS_ACTIVE) {
                throw new DomainException('Kurir yang dipilih belum berstatus Aktif Terverifikasi.', 422, 'COURIER_NOT_ACTIVE');
            }

            if ($profile->deposit_balance_idr < $settings->min_courier_deposit_idr) {
                throw new DomainException('Saldo deposit kurir di bawah batas minimal.', 422, 'INSUFFICIENT_DEPOSIT');
            }

            $order->courier_id = $courierUserId;
            $order->status = 'menuju_jemput';
            $order->accepted_at = now();
            $order->save();

            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $admin->id,
                'from_status' => 'menunggu_kurir',
                'to_status' => 'menuju_jemput',
                'note' => 'Ditugaskan manual oleh Admin Kota ke mitra kurir.',
            ]);

            return $order;
        });
    }

    public function unassignCourier(int $orderId, User $admin, string $reason): Order
    {
        return DB::transaction(function () use ($orderId, $admin, $reason): Order {
            $order = Order::where('id', $orderId)->lockForUpdate()->firstOrFail();
            if ($order->status !== 'menuju_jemput') {
                throw new DomainException('Penugasan hanya dapat dilepas saat kurir masih Menuju Jemput.', 409, 'CANNOT_UNASSIGN');
            }

            $order->courier_id = null;
            $order->status = 'menunggu_kurir';
            $order->accepted_at = null;
            $order->save();

            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $admin->id,
                'from_status' => 'menuju_jemput',
                'to_status' => 'menunggu_kurir',
                'note' => 'Penugasan kurir dibatalkan Admin: '.$reason,
            ]);

            return $order;
        });
    }

    /**
     * Neutralize spreadsheet formula injection characters (=, +, -, @, \t, \r).
     */
    public static function safeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }
}
