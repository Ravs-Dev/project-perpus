<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class QrScannerController extends Controller
{
    public function verifyScan(Request $request)
    {
        $rawCode = $request->input('qr_code')
            ?? $request->input('token')
            ?? $request->input('code')
            ?? $request->input('qr_token');

        if (!$rawCode) {
            return response()->json([
                'success' => false,
                'message' => 'Data QR Code kosong / tidak terbaca.',
            ], 422);
        }

        $searchValue = trim($rawCode);
        $decoded = json_decode($searchValue, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $searchValue = $decoded['member_qr_token']
                ?? $decoded['token']
                ?? $decoded['nim']
                ?? $searchValue;
        }

        $mahasiswa = User::where('role', 'mahasiswa')
            ->where(function ($q) use ($searchValue) {
                $q->where('member_qr_token', $searchValue)
                  ->orWhere('nim', $searchValue)
                  ->orWhere('pin_manual', $searchValue);
            })
            ->first();

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah diperbarui.',
            ], 404);
        }

        // ANTI DOUBLE-SCAN: Jika baru saja sukses di-scan dalam 15 detik terakhir, tetap anggap sukses
        if ($mahasiswa->qr_verified_at && Carbon::parse($mahasiswa->qr_verified_at)->diffInSeconds(now()) < 15) {
            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil! Akses dashboard ' . $mahasiswa->name . ' telah dibuka.',
                'user' => [
                    'id' => $mahasiswa->id,
                    'name' => $mahasiswa->name,
                    'nim' => $mahasiswa->nim,
                ],
            ]);
        }

        // Bandingkan waktu menggunakan UNIX timestamp agar akurat
        if ($mahasiswa->qr_expires_at) {
            $expiresTimestamp = Carbon::parse($mahasiswa->qr_expires_at)->timestamp;
            if (now()->timestamp > $expiresTimestamp) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code sudah kedaluwarsa. Silakan arahkan kamera ke QR terbaru!',
                ], 422);
            }
        }

        return $this->completeVerification($mahasiswa, 'qr');
    }

    public function manualCheckIn(Request $request)
    {
        $code = $request->input('pin')
            ?? $request->input('pin_manual')
            ?? $request->input('nim')
            ?? $request->input('token');

        if (!$code) {
            return response()->json([
                'success' => false,
                'message' => 'Masukkan PIN atau NIM terlebih dahulu.',
            ], 422);
        }

        $mahasiswa = User::where('role', 'mahasiswa')
            ->where(function ($q) use ($code) {
                $q->where('pin_manual', trim($code))
                  ->orWhere('nim', trim($code))
                  ->orWhere('member_qr_token', trim($code));
            })
            ->first();

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'PIN atau NIM mahasiswa tidak valid.',
            ], 404);
        }

        return $this->completeVerification($mahasiswa, 'manual');
    }

    private function completeVerification(User $mahasiswa, string $method)
    {
        $mahasiswa->update([
            'qr_verified_at' => now(),
            'qr_expires_at' => null,
        ]);

        try {
            if (Schema::hasTable('visitor_logs')) {
                $columns = Schema::getColumnListing('visitor_logs');
                $logData = [];

                if (in_array('user_id', $columns)) $logData['user_id'] = $mahasiswa->id;
                if (in_array('check_in_at', $columns)) $logData['check_in_at'] = now();
                if (in_array('visited_at', $columns)) $logData['visited_at'] = now();
                if (in_array('entry_time', $columns)) $logData['entry_time'] = now();
                if (in_array('method', $columns)) $logData['method'] = $method;
                if (in_array('check_in_method', $columns)) $logData['check_in_method'] = $method;
                if (in_array('status', $columns)) $logData['status'] = 'checked_in';
                if (in_array('created_at', $columns)) $logData['created_at'] = now();
                if (in_array('updated_at', $columns)) $logData['updated_at'] = now();

                if (!empty($logData)) {
                    DB::table('visitor_logs')->insert($logData);
                }
            }
        } catch (Throwable $e) {
            // Abaikan error log
        }

        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil! Akses dashboard ' . $mahasiswa->name . ' telah dibuka.',
            'user' => [
                'id' => $mahasiswa->id,
                'name' => $mahasiswa->name,
                'nim' => $mahasiswa->nim,
            ],
        ]);
    }
}