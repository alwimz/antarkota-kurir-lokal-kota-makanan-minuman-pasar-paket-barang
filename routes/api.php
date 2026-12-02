<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CourierController;
use App\Http\Controllers\Api\V1\CourierWalletController;
use App\Http\Controllers\Api\V1\CustomerAddressController;
use App\Http\Controllers\Api\V1\CustomerOrderController;
use App\Http\Controllers\Api\V1\OrderMessageController;
use App\Http\Controllers\Api\V1\PublicController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function (): void {
    // Public Endpoints
    Route::get('/health', [PublicController::class, 'health']);
    Route::get('/zones', [PublicController::class, 'zones']);
    Route::get('/promos/active', [PublicController::class, 'activePromos']);
    Route::get('/settings/public', [PublicController::class, 'publicSettings']);
    Route::post('/orders/quote', [PublicController::class, 'quote']);
    Route::get('/track/{resi}', [PublicController::class, 'track']);

    // Auth Endpoints (strict throttle:auth)
    Route::prefix('auth')->middleware('throttle:auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'registerCustomer']);
        Route::post('/register-courier', [AuthController::class, 'registerCourier']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

        // Shared Chat In-App (Customer & Assigned Courier)
        Route::get('/orders/{order}/messages', [OrderMessageController::class, 'index']);
        Route::post('/orders/{order}/messages', [OrderMessageController::class, 'store']);

        // Customer Endpoints
        Route::prefix('customer')->middleware('role:customer')->group(function (): void {
            Route::get('/addresses', [CustomerAddressController::class, 'index']);
            Route::post('/addresses', [CustomerAddressController::class, 'store']);
            Route::put('/addresses/{address}', [CustomerAddressController::class, 'update']);
            Route::delete('/addresses/{address}', [CustomerAddressController::class, 'destroy']);

            Route::get('/orders', [CustomerOrderController::class, 'index']);
            Route::post('/orders', [CustomerOrderController::class, 'store']);
            Route::get('/orders/{order}', [CustomerOrderController::class, 'show']);
            Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel']);
            Route::post('/orders/{order}/review', [CustomerOrderController::class, 'review']);
        });

        // Courier Endpoints
        Route::prefix('courier')->middleware('role:courier')->group(function (): void {
            Route::patch('/availability', [CourierController::class, 'availability']);
            Route::get('/pool', [CourierController::class, 'pool']);
            Route::get('/orders', [CourierController::class, 'orders']);
            Route::get('/orders/{order}', [CourierController::class, 'show']);
            Route::post('/orders/{id}/take', [CourierController::class, 'take']);
            Route::post('/orders/{order}/pickup', [CourierController::class, 'pickup']);
            Route::post('/orders/{order}/transit', [CourierController::class, 'transit']);
            Route::post('/orders/{order}/complete', [CourierController::class, 'complete']);

            Route::get('/wallet', [CourierWalletController::class, 'index']);
            Route::post('/wallet/topup', [CourierWalletController::class, 'storeTopup']);
            Route::post('/wallet/withdraw', [CourierWalletController::class, 'storeWithdraw']);
        });
    });
});
