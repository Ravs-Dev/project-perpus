<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\VisitorLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $chartData = [];

        $hasLoans = Schema::hasTable('loans');
        $hasVisitors = Schema::hasTable('visitor_logs');
        $hasFines = Schema::hasTable('fines');
        $hasBooks = Schema::hasTable('books');

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData[] = [
                'label' => $days[$date->dayOfWeek],
                'fullDate' => $date->format('d M'),
                'pinjam' => $hasLoans ? Loan::whereDate('created_at', $date)->count() : 0,
                'kembali' => $hasLoans ? Loan::whereIn('status', ['kembali', 'dikembalikan', 'returned'])->whereDate('updated_at', $date)->count() : 0,
                'pengunjung' => $hasVisitors ? VisitorLog::whereDate('created_at', $date)->count() : 0,
            ];
        }

        // Deteksi otomatis nama kolom denda & status lunas di tabel fines
        $unpaidFines = 0;
        if ($hasFines) {
            $fineQuery = Fine::query();
            if (Schema::hasColumn('fines', 'is_paid')) {
                $fineQuery->where('is_paid', false);
            } elseif (Schema::hasColumn('fines', 'status')) {
                $fineQuery->whereIn('status', ['belum_lunas', 'unpaid', 'pending']);
            }

            if (Schema::hasColumn('fines', 'jumlah')) {
                $unpaidFines = $fineQuery->sum('jumlah');
            } elseif (Schema::hasColumn('fines', 'amount')) {
                $unpaidFines = $fineQuery->sum('amount');
            } elseif (Schema::hasColumn('fines', 'nominal')) {
                $unpaidFines = $fineQuery->sum('nominal');
            }
        }

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalBooks' => $hasBooks ? Book::count() : 0,
                'activeLoans' => $hasLoans ? Loan::where('status', 'dipinjam')->count() : 0,
                'todayVisitors' => $hasVisitors ? VisitorLog::whereDate('created_at', Carbon::today())->count() : 0,
                'unpaidFines' => $unpaidFines,
            ],
            'books' => $hasBooks ? Book::latest()->get() : [],
            'activeLoans' => $hasLoans ? Loan::with(['user', 'book'])->where('status', 'dipinjam')->latest()->get() : [],
            'visitors' => $hasVisitors ? VisitorLog::with('user')->latest()->take(30)->get() : [],
            'fines' => $hasFines ? Fine::with('user')->latest()->get() : [],
            'chartData' => $chartData,
        ]);
    }

    public function payFine(Fine $fine)
    {
        if (Schema::hasColumn('fines', 'is_paid')) {
            $fine->update(['is_paid' => true]);
        } elseif (Schema::hasColumn('fines', 'status')) {
            $fine->update(['status' => 'lunas']);
        }

        return back();
    }
}