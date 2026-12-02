<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Web\CustomerWebController;
use App\Http\Controllers\Web\PublicPortalController;
use App\Http\Controllers\Web\WebAuthController;
use Illuminate\Support\Facades\Route;

// Public Portal & Cek Resi Tanpa Login
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/track', [PublicPortalController::class, 'track'])->name('track.index');
Route::get('/track/{resi}', [PublicPortalController::class, 'track'])->name('track.show');

// Auth Web Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:auth')->name('login.store');
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'registerCustomer'])->middleware('throttle:auth')->name('register.store');
    Route::get('/daftar-kurir', [WebAuthController::class, 'showCourierRegister'])->name('courier.register.form');
    Route::post('/daftar-kurir', [WebAuthController::class, 'registerCourier'])->middleware('throttle:auth')->name('courier.register.store');
});

Route::post('/logout', [WebAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/mitra-kurir/status', [WebAuthController::class, 'courierStatus'])
    ->middleware('auth')
    ->name('courier.web.status');

// Customer Web Portal (Admin can preview GET pages safely; mutations strictly require customer)
Route::middleware(['auth', 'role:customer,admin'])->group(function (): void {
    Route::get('/pesan', [CustomerWebController::class, 'createOrder'])->name('customer.orders.create');
    Route::get('/pesanan', [CustomerWebController::class, 'orders'])->name('customer.orders.index');
    Route::get('/pesanan/{resi}', [CustomerWebController::class, 'showOrder'])->name('customer.orders.show');
});

Route::middleware(['auth', 'role:customer'])->group(function (): void {
    Route::post('/pesan', [CustomerWebController::class, 'storeOrder'])->name('customer.orders.store');
    Route::post('/pesanan/{order}/cancel', [CustomerWebController::class, 'cancelOrder'])->name('customer.orders.cancel');
    Route::post('/pesanan/{order}/review', [CustomerWebController::class, 'reviewOrder'])->name('customer.orders.review');
    Route::post('/pesanan/{order}/messages', [CustomerWebController::class, 'sendMessage'])->name('customer.orders.messages.store');
});

// Admin Pusat Kota (/admin/* — explicit full paths for route discovery)
Route::name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/admin', fn () => redirect()->route('admin.dashboard'));
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/admin/orders/download-csv', [AdminOrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/admin/orders/{order}/assign', [AdminOrderController::class, 'assign'])->name('orders.assign');
    Route::post('/admin/orders/{order}/unassign', [AdminOrderController::class, 'unassign'])->name('orders.unassign');
    Route::post('/admin/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/admin/zones', [AdminManagementController::class, 'zones'])->name('zones.index');
    Route::post('/admin/zones', [AdminManagementController::class, 'storeZone'])->name('zones.store');
    Route::put('/admin/zones/{zone}', [AdminManagementController::class, 'updateZone'])->name('zones.update');
    Route::patch('/admin/zones/{zone}/toggle', [AdminManagementController::class, 'toggleZone'])->name('zones.toggle');
    Route::delete('/admin/zones/{zone}', [AdminManagementController::class, 'destroyZone'])->name('zones.destroy');

    Route::get('/admin/couriers', [AdminManagementController::class, 'couriers'])->name('couriers.index');
    Route::post('/admin/couriers/{courierProfile}/approve', [AdminManagementController::class, 'approveCourier'])->name('couriers.approve');
    Route::post('/admin/couriers/{courierProfile}/reject', [AdminManagementController::class, 'rejectCourier'])->name('couriers.reject');
    Route::post('/admin/couriers/{courierProfile}/suspend', [AdminManagementController::class, 'suspendCourier'])->name('couriers.suspend');
    Route::post('/admin/couriers/{courierProfile}/activate', [AdminManagementController::class, 'activateCourier'])->name('couriers.activate');

    Route::get('/admin/finance', [AdminManagementController::class, 'finance'])->name('finance.index');
    Route::post('/admin/finance/topups/{topup}/approve', [AdminManagementController::class, 'approveTopup'])->name('finance.topups.approve');
    Route::post('/admin/finance/topups/{topup}/reject', [AdminManagementController::class, 'rejectTopup'])->name('finance.topups.reject');
    Route::post('/admin/finance/withdraws/{withdraw}/approve', [AdminManagementController::class, 'approveWithdraw'])->name('finance.withdraws.approve');
    Route::post('/admin/finance/withdraws/{withdraw}/reject', [AdminManagementController::class, 'rejectWithdraw'])->name('finance.withdraws.reject');
    Route::post('/admin/finance/cod/{cod}/reconcile', [AdminManagementController::class, 'reconcileCod'])->name('finance.cod.reconcile');

    Route::get('/admin/promos', [AdminManagementController::class, 'promos'])->name('promos.index');
    Route::post('/admin/promos', [AdminManagementController::class, 'storePromo'])->name('promos.store');
    Route::put('/admin/promos/{promo}', [AdminManagementController::class, 'updatePromo'])->name('promos.update');
    Route::patch('/admin/promos/{promo}/toggle', [AdminManagementController::class, 'togglePromo'])->name('promos.toggle');

    Route::get('/admin/customers', [AdminManagementController::class, 'customers'])->name('customers.index');
    Route::patch('/admin/customers/{user}/toggle', [AdminManagementController::class, 'toggleCustomer'])->name('customers.toggle');

    Route::get('/admin/settings', [AdminManagementController::class, 'settings'])->name('settings.index');
    Route::put('/admin/settings', [AdminManagementController::class, 'updateSettings'])->name('settings.update');
});
