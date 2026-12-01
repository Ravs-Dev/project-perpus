<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, Fine, Loan, QrSession, User, VisitorLog};
use Carbon\Carbon;
use Illuminate\Http\Request;

class QrScannerController extends Controller
{
    private function hitungDenda(Carbon $jatuhTempo, Carbon $waktuKembali): array
    {
        if ($waktuKembali->lessThanOrEqualTo($jatuhTempo)) {
            return ['jam' => 0, 'total' => 0];
        }

        $jamTerlambat = (int) ceil($jatuhTempo->diffInMinutes($waktuKembali) / 60);

        if ($jamTerlambat <= 3) {
            $total = $jamTerlambat * 1000;
        } else {
            $total = 3000 + (($jamTerlambat - 3) * 2000);
        }

        return ['jam' => $jamTerlambat, 'total' => $total];
    }

    public function verifyScan(Request $request)
    {
        $code = $request->input('qr_code');

        // 1. Cek apakah QR adalah Kartu Anggota Tetap (Absensi Masuk Perpus)
        $member = User::where('member_qr_token', $code)->first();
        if ($member) {
            VisitorLog::create([
                'user_id' => $member->id,
                'waktu_masuk' => now(),
                'metode' => 'qr'
            ]);

            return response()->json([
                'status' => 'success',
                'type' => 'masuk',
                'message' => "Selamat datang, {$member->name} ({$member->nim})! Kunjungan tercatat."
            ]);
        }

        // 2. Cek apakah QR adalah Sesi Dinamis (Peminjaman / Pengembalian Buku)
        $session = QrSession::with(['user', 'book'])
            ->where('token', $code)
            ->where('status', 'aktif')
            ->first();

        if (!$session || now()->greaterThan($session->expires_at)) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code tidak valid atau sesi sudah kedaluwarsa!'
            ], 422);
        }

        // Proses Peminjaman Buku
        if ($session->jenis === 'pinjam') {
            if ($session->book->stok < 1) {
                return response()->json(['status' => 'error', 'message' => 'Stok buku habis!'], 400);
            }

            Loan::create([
                'user_id' => $session->user_id,
                'book_id' => $session->book_id,
                'waktu_pinjam' => now(),
                'waktu_jatuh_tempo' => now()->addHours(24),
                'status' => 'dipinjam'
            ]);

            $session->book->decrement('stok');
            $session->update(['status' => 'selesai']);

            return response()->json([
                'status' => 'success',
                'message' => "Peminjaman berhasil: {$session->book->judul} oleh {$session->user->name}."
            ]);
        }

        // Proses Pengembalian Buku + Cek Terlambat
        if ($session->jenis === 'kembali') {
            $loan = Loan::where('user_id', $session->user_id)
                ->where('book_id', $session->book_id)
                ->where('status', 'dipinjam')
                ->first();

            if (!$loan) {
                return response()->json(['status' => 'error', 'message' => 'Data peminjaman aktif tidak ditemukan!'], 404);
            }

            $now = now();
            $dendaInfo = $this->hitungDenda(Carbon::parse($loan->waktu_jatuh_tempo), $now);

            $loan->update([
                'waktu_kembali' => $now,
                'status' => 'kembali'
            ]);
            $session->book->increment('stok');
            $session->update(['status' => 'selesai']);

            if ($dendaInfo['total'] > 0) {
                Fine::create([
                    'loan_id' => $loan->id,
                    'user_id' => $session->user_id,
                    'jam_terlambat' => $dendaInfo['jam'],
                    'total_denda' => $dendaInfo['total'],
                    'status_bayar' => 'belum_dibayar'
                ]);

                return response()->json([
                    'status' => 'warning',
                    'message' => "Buku dikembalikan (Terlambat {$dendaInfo['jam']} jam). Denda: Rp " . number_format($dendaInfo['total'], 0, ',', '.')
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => "Buku '{$session->book->judul}' berhasil dikembalikan tepat waktu."
            ]);
        }
    }
}