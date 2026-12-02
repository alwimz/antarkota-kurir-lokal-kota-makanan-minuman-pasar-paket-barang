<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterCourierRequest;
use App\Http\Requests\RegisterCustomerRequest;
use App\Models\CourierProfile;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function registerCustomer(RegisterCustomerRequest $request): JsonResponse
    {
        $user = $this->authService->registerCustomer($request->validated());

        $token = $user->createToken('mobile-customer')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran pelanggan berhasil.',
            'data' => [
                'token' => $token,
                'user' => $this->serializeUser($user),
                'courier_profile' => null,
            ],
        ], 201);
    }

    public function registerCourier(RegisterCourierRequest $request): JsonResponse
    {
        $user = $this->authService->registerCourier($request->validated());
        $profile = $user->courierProfile;

        $token = $user->createToken('mobile-courier')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran mitra kurir berhasil. Menunggu verifikasi Admin Kota.',
            'data' => [
                'token' => $token,
                'user' => $this->serializeUser($user),
                'courier_profile' => $this->serializeCourierProfile($profile),
            ],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        $identifier = strtolower(trim((string) ($data['login'] ?? $data['email'] ?? '')));

        $user = User::with('courierProfile.homeZone')
            ->where(function ($q) use ($identifier): void {
                $q->whereRaw('LOWER(email) = ?', [$identifier])
                    ->orWhere('phone', $identifier);
            })
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email/No. HP atau kata sandi salah.',
                'error_code' => 'INVALID_CREDENTIALS',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin Kota.',
                'error_code' => 'ACCOUNT_INACTIVE',
            ], 403);
        }

        if ($user->isCourier() && $user->courierProfile) {
            $profile = $user->courierProfile;
            if ($profile->verification_status === CourierProfile::STATUS_SUSPENDED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun mitra kurir Anda sedang ditangguhkan: '.($profile->rejection_reason ?: 'Hubungi Admin Kota.'),
                    'error_code' => 'COURIER_SUSPENDED',
                ], 403);
            }

            if ($profile->verification_status === CourierProfile::STATUS_REJECTED) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pendaftaran mitra kurir Anda ditolak: '.($profile->rejection_reason ?: 'Hubungi Admin Kota.'),
                    'error_code' => 'COURIER_REJECTED',
                ], 403);
            }
        }

        $token = $user->createToken($data['device_name'] ?? 'antarkota-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Berhasil masuk.',
            'data' => [
                'token' => $token,
                'user' => $this->serializeUser($user),
                'courier_profile' => $user->courierProfile ? $this->serializeCourierProfile($user->courierProfile) : null,
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('courierProfile.homeZone');
        $stats = [];

        if ($user->isCustomer()) {
            $stats = [
                'completed_orders' => $user->customerOrders()->where('status', 'selesai')->count(),
                'ongoing_orders' => $user->customerOrders()->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
                'saved_addresses' => $user->addresses()->count(),
            ];
        } elseif ($user->isCourier()) {
            $todayCompleted = $user->courierOrders()
                ->where('status', 'selesai')
                ->whereDate('completed_at', today())
                ->get();
            $stats = [
                'today_completed' => $todayCompleted->count(),
                'today_earning_idr' => (int) $todayCompleted->sum('courier_net_earning_idr'),
                'pending_cod_idr' => (int) $user->codReconciliations()->where('status', 'pending')->sum('cash_collected_idr'),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Profil pengguna aktif.',
            'data' => [
                'user' => $this->serializeUser($user),
                'courier_profile' => $user->courierProfile ? $this->serializeCourierProfile($user->courierProfile) : null,
                'stats' => $stats,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar dari aplikasi.',
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
        ]);

        $user = $request->user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi saat ini tidak cocok.',
                'error_code' => 'INVALID_PASSWORD',
            ], 422);
        }

        $user->password = $validated['password'];
        $user->save();

        // Revoke all old tokens on password change
        $user->tokens()->delete();
        $newToken = $user->createToken('antarkota-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui dan sesi lama dicabut.',
            'data' => ['token' => $newToken],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeCourierProfile(CourierProfile $profile): array
    {
        return [
            'id' => $profile->id,
            'home_zone_id' => $profile->home_zone_id,
            'home_zone_name' => $profile->homeZone?->name,
            'vehicle_type' => $profile->vehicle_type,
            'vehicle_plate' => $profile->vehicle_plate,
            'verification_status' => $profile->verification_status,
            'rejection_reason' => $profile->rejection_reason,
            'is_online' => $profile->is_online,
            'deposit_balance_idr' => $profile->deposit_balance_idr,
            'rating_avg' => $profile->rating_avg,
            'completed_orders_count' => $profile->completed_orders_count,
            'verified_at' => $profile->verified_at?->toIso8601String(),
        ];
    }
}
