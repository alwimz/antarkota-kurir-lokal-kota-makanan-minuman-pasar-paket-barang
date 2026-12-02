<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCustomer()) {
            return $order->customer_id === $user->id;
        }

        if ($user->isCourier()) {
            return $order->courier_id === $user->id;
        }

        return false;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCustomer() && $order->customer_id === $user->id;
    }

    public function review(User $user, Order $order): bool
    {
        return $user->isCustomer() && $order->customer_id === $user->id;
    }

    public function chat(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCustomer()) {
            return $order->customer_id === $user->id;
        }

        if ($user->isCourier()) {
            return $order->courier_id === $user->id;
        }

        return false;
    }

    public function courierOperate(User $user, Order $order): bool
    {
        return $user->isCourier() && $order->courier_id === $user->id;
    }
}
