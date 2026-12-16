<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Pastikan akun staf yang sedang login masih berstatus aktif.
     * Jika akun dinonaktifkan oleh Super Admin saat sesi berlangsung, paksa logout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Sesi Anda diakhiri karena akun telah dinonaktifkan oleh Administrator.',
            ]);
        }

        return $next($request);
    }
}
