<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\{Book, Loan, QrSession};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Mahasiswa/Dashboard', [
            'user' => $user,
            'books' => Book::latest()->get(),
            'activeLoans' => Loan::with('book')
                ->where('user_id', $user->id)
                ->where('status', 'dipinjam')
                ->get(),
        ]);
    }

    public function createQrSession(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jenis' => 'required|in:pinjam,kembali',
        ]);

        $session = QrSession::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'token' => 'SES-' . strtoupper(Str::random(12)),
            'jenis' => $request->jenis,
            'status' => 'aktif',
            'expires_at' => now()->addMinutes(5),
        ]);

        return response()->json([
            'token' => $session->token,
            'expires_at' => $session->expires_at->format('H:i:s'),
        ]);
    }
}