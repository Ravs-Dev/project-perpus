<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, Fine, Loan, VisitorLog};
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'books' => Book::latest()->get(),
            'visitors' => VisitorLog::with('user')->latest('waktu_masuk')->get(),
            'fines' => Fine::with('user')->latest()->get(),
            'stats' => [
                'pinjam' => Loan::where('status', 'dipinjam')->count(),
                'denda_belum' => Fine::where('status_bayar', 'belum_dibayar')->sum('total_denda'),
                'pengunjung' => VisitorLog::whereDate('waktu_masuk', today())->count(),
                'total_denda' => Fine::where('status_bayar', 'sudah_dibayar')->sum('total_denda'),
            ]
        ]);
    }

    public function payFine(Fine $fine)
    {
        $fine->update([
            'status_bayar' => 'sudah_dibayar',
            'tgl_bayar' => now(),
        ]);

        return back();
    }
}