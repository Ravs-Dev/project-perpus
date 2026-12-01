<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\QrScannerController;
use App\Http\Controllers\Mahasiswa\StudentDashboardController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'books' => Book::latest()->take(8)->get(),
    ]);
})->name('home');

// Redirect otomatis dari /dashboard bawaan Breeze sesuai role
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('mahasiswa.dashboard');
})->middleware(['auth'])->name('dashboard');

// Route Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/books', [BookController::class, 'store'])->name('admin.books.store');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');
    Route::post('/scan/verify', [QrScannerController::class, 'verifyScan'])->name('admin.scan.verify');
    Route::post('/fines/{fine}/pay', [AdminDashboardController::class, 'payFine'])->name('admin.fines.pay');
});

// Route Khusus Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('mahasiswa.dashboard');
    Route::post('/qr-session', [StudentDashboardController::class, 'createQrSession'])->name('mahasiswa.qr.session');
});

require __DIR__.'/auth.php';