<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureQrVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user()?->fresh();

        if ($user && $user->role === 'mahasiswa') {
            // Jika belum terverifikasi QR, arahkan ke halaman QR
            if (is_null($user->qr_verified_at)) {
                $request->session()->forget('mahasiswa_last_activity');
                return redirect()->route('mahasiswa.qr.wait');
            }

            $lastActivity = $request->session()->get('mahasiswa_last_activity');
            $idleLimitSeconds = 15 * 60; // 15 menit (900 detik)

            // Jika diam >= 15 menit, kunci QR kembali tanpa logout dari akun
            if ($lastActivity && (now()->timestamp - $lastActivity) >= $idleLimitSeconds) {
                $user->update([
                    'qr_verified_at' => null,
                    'qr_expires_at' => null,
                ]);
                $request->session()->forget('mahasiswa_last_activity');

                return redirect()->route('mahasiswa.qr.wait');
            }

            // Perbarui timestamp aktivitas terakhir
            $request->session()->put('mahasiswa_last_activity', now()->timestamp);
        }

        return $next($request);
    }
}