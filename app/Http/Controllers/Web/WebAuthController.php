<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterCourierRequest;
use App\Http\Requests\RegisterCustomerRequest;
use App\Models\User;
use App\Models\Zone;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required_without:email', 'nullable', 'string', 'max:150'],
            'email' => ['required_without:login', 'nullable', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $identifier = strtolower(trim((string) ($validated['login'] ?? $validated['email'] ?? '')));

        $user = User::where(function ($q) use ($identifier): void {
            $q->whereRaw('LOWER(email) = ?', [$identifier])
                ->orWhere('phone', $identifier);
        })->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()->withInput($request->only('login', 'email'))
                ->withErrors(['login' => 'Email/No. HP atau kata sandi tidak sesuai.']);
        }

        if (! $user->is_active) {
            return back()->withInput($request->only('login', 'email'))
                ->withErrors(['login' => 'Akun Anda sedang dinonaktifkan oleh Admin Kota.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isCourier()) {
            return redirect()->route('courier.web.status');
        }

        return redirect()->intended(route('customer.orders.index'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function registerCustomer(RegisterCustomerRequest $request): RedirectResponse
    {
        $user = $this->authService->registerCustomer($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.orders.create')
            ->with('success', 'Selamat datang di AntarKota! Akun pelanggan Anda sudah aktif.');
    }

    public function showCourierRegister(): View
    {
        $zones = Zone::where('is_active', true)->orderBy('name')->limit(100)->get();

        return view('auth.register-courier', ['zones' => $zones]);
    }

    public function registerCourier(RegisterCourierRequest $request): RedirectResponse
    {
        $user = $this->authService->registerCourier($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('courier.web.status')
            ->with('success', 'Pendaftaran Mitra Kurir berhasil! Akun Anda sedang ditinjau Admin Kota.');
    }

    public function courierStatus(): View|RedirectResponse
    {
        $user = auth()->user()->load('courierProfile.homeZone');
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isCustomer()) {
            return redirect()->route('customer.orders.index');
        }

        return view('auth.courier-status', ['user' => $user, 'profile' => $user->courierProfile]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
