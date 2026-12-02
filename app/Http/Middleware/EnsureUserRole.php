<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi autentikasi diperlukan. Silakan masuk kembali.',
                    'error_code' => 'UNAUTHENTICATED',
                ], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->is_active) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda sedang dinonaktifkan oleh Admin Kota.',
                    'error_code' => 'ACCOUNT_INACTIVE',
                ], 403);
            }

            auth()->logout();

            return redirect()->route('login')->withErrors(['login' => 'Akun Anda sedang dinonaktifkan oleh Admin Kota.']);
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk mengakses fitur ini.',
                    'error_code' => 'FORBIDDEN_ROLE',
                ], 403);
            }

            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
