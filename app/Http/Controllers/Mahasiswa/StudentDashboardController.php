<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\QrSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Pastikan user memiliki token QR anggota & PIN manual jika masih kosong
        if (empty($user->member_qr_token) || empty($user->pin_manual)) {
            $user->member_qr_token = $user->member_qr_token ?: 'MBR-' . strtoupper(Str::random(12));
            $user->pin_manual = $user->pin_manual ?: (string) random_int(100000, 999999);
            $user->save();
        }

        $books = Book::orderBy('judul', 'asc')->get();

        $activeLoans = Loan::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->latest()
            ->get();

        return Inertia::render('Mahasiswa/Dashboard', [
            'user' => $user,
            'books' => $books,
            'activeLoans' => $activeLoans,
        ]);
    }

    public function generateQrSession(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jenis' => 'required|in:pinjam,kembali',
        ]);

        $user = $request->user();
        $token = 'QR-' . strtoupper(Str::random(16));
        $expiresAt = now()->addMinutes(5);

        $session = QrSession::create([
            'user_id' => $user->id,
            'book_id' => $request->book_id,
            'token' => $token,
            'jenis' => $request->jenis,
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'token' => $session->token,
            'expires_at' => $expiresAt->format('H:i:s'),
        ]);
    }
}
