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

    private function generateNewToken($user): string
    {
        $newToken = 'MHS-' . $user->id . '-' . Str::upper(Str::random(12));

        $user->update([
            'member_qr_token' => $newToken,
            'qr_expires_at' => now()->addMinutes(10), // Token QR berlaku selama 10 menit
        ]);

        return $newToken;
    }
}