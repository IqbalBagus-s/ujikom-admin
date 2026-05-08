<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthAdmin
{
    private const SESSION_LIFETIME_SECONDS = 1800;

    public function handle(Request $request, Closure $next)
    {
        $guard = Auth::guard('admin');

        if (!$guard->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Deteksi: apakah user ini diautentikasi via remember cookie?
        // Caranya: simpan flag saat login biasa, absen flag = via remember token
        $loginedViaSession = $request->session()->get('auth_via_session', false);

        if (!$loginedViaSession) {
            // User diautentikasi via remember token — bypass timeout
            // Tandai sebagai session aktif untuk request berikutnya
            $request->session()->put('auth_via_session', true);
            $request->session()->put('last_activity', time());
            return $next($request);
        }

        // Cek timeout untuk session biasa
        $lastActivity = $request->session()->get('last_activity');

        if ($lastActivity !== null && (time() - $lastActivity) > self::SESSION_LIFETIME_SECONDS) {
            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        $request->session()->put('last_activity', time());

        return $next($request);
    }
}