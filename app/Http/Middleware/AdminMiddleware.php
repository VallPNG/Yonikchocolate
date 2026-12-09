<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Batas waktu tidak aktif (detik) sebelum sesi admin berakhir otomatis (30 menit).
     */
    private const INACTIVITY_TIMEOUT_SECONDS = 1800;

    /**
     * Memastikan hanya pengguna terautentikasi dengan peran 'admin' yang dapat mengakses route admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || Auth::user()->peran !== 'admin') {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Akses ditolak. Anda harus masuk sebagai Administrator Yonik Chocolate untuk mengakses halaman ini.');
        }

        $lastActivity = $request->session()->get('admin_last_activity');

        if ($lastActivity !== null && (now()->timestamp - (int) $lastActivity) > self::INACTIVITY_TIMEOUT_SECONDS) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Sesi Anda telah berakhir otomatis karena tidak aktif. Silakan masuk kembali.');
        }

        $request->session()->put('admin_last_activity', now()->timestamp);

        return $next($request);
    }
}
