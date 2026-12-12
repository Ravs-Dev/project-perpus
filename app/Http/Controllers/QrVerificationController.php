<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QrVerificationController extends Controller
{
    public function showQr(Request $request)
    {
        $user = $request->user()->fresh();

        if (!is_null($user->qr_verified_at)) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $token = $this->generateNewToken($user);

        return inertia('Mahasiswa/WaitQr', [
            'qrToken' => $token,
            'pinManual' => $user->pin_manual,
            'namaMahasiswa' => $user->name,
            'nim' => $user->nim,
        ]);
    }

    public function refreshToken(Request $request)
    {
        $user = $request->user()->fresh();

        if (!is_null($user->qr_verified_at)) {
            return response()->json([
                'verified' => true,
            ]);
        }

        $token = $this->generateNewToken($user);

        return response()->json([
            'verified' => false,
            'qrToken' => $token,
        ]);
    }

    public function checkQrStatus(Request $request)
    {
        $user = $request->user()->fresh();

        return response()->json([
            'verified' => !is_null($user->qr_verified_at),
        ]);
    }

    // Kunci ulang QR karena idle 15 menit (tanpa logout dari akun)
    public function lockQr(Request $request)
    {
        $user = $request->user();

        if ($user && $user->role === 'mahasiswa') {
            $user->update([
                'qr_verified_at' => null,
                'qr_expires_at' => null,
            ]);
            $request->session()->forget('mahasiswa_last_activity');
        }

        return redirect()->route('mahasiswa.qr.wait');
    }

    private function generateNewToken($user): string
    {
        $newToken = 'MHS-' . $user->id . '-' . Str::upper(Str::random(12));

        $user->update([
            'member_qr_token' => $newToken,
            'qr_expires_at' => now()->addMinutes(11), // 10 menit tampil + 1 menit toleransi scan
        ]);

        return $newToken;
    }
}