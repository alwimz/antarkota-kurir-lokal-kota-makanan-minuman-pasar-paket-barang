<?php

namespace App\Services;

use App\Models\CourierProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register a new customer account inside a transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function registerCustomer(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = new User;
            $user->name = trim((string) $data['name']);
            $user->email = strtolower(trim((string) $data['email']));
            $user->phone = trim((string) $data['phone']);
            $user->password = $data['password'];
            $user->role = User::ROLE_CUSTOMER;
            $user->is_active = true;
            $user->save();

            return $user;
        });
    }

    /**
     * Register a new courier account and pending courier profile atomically.
     *
     * @param  array<string, mixed>  $data
     */
    public function registerCourier(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = new User;
            $user->name = trim((string) $data['name']);
            $user->email = strtolower(trim((string) $data['email']));
            $user->phone = trim((string) $data['phone']);
            $user->password = $data['password'];
            $user->role = User::ROLE_COURIER;
            $user->is_active = true;
            $user->save();

            $profile = new CourierProfile;
            $profile->user_id = $user->id;
            $profile->home_zone_id = (int) $data['home_zone_id'];
            $profile->vehicle_type = trim((string) $data['vehicle_type']);
            $profile->vehicle_plate = strtoupper(trim((string) $data['vehicle_plate']));
            $profile->verification_status = CourierProfile::STATUS_PENDING;
            $profile->is_online = false;
            $profile->deposit_balance_idr = 0;
            $profile->save();

            $user->setRelation('courierProfile', $profile->load('homeZone'));

            return $user;
        });
    }
}
