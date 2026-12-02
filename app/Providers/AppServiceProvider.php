<?php

namespace App\Providers;

use App\Models\CustomerAddress;
use App\Models\Order;
use App\Policies\CustomerAddressPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(CustomerAddress::class, CustomerAddressPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);

        RateLimiter::for('auth', function (Request $request): Limit {
            $loginKey = strtolower(trim((string) ($request->input('login') ?? $request->input('email') ?? '')));

            return Limit::perMinute(5)->by($request->ip().'|'.$loginKey);
        });

        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(120)->by((string) ($request->user()?->id ?: $request->ip()));
        });
    }
}
