<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\QrScannerController;
use App\Http\Controllers\Mahasiswa\StudentDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrVerificationController;
use App\Http\Middleware\EnsureQrVerified;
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
    $user = auth()->user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('mahasiswa.dashboard');
})->middleware(['auth'])->name('dashboard');

// Route Profile & Halaman Tunggu QR Mahasiswa (TIDAK boleh dikunci EnsureQrVerified)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Halaman QR Mahasiswa, Polling Status, & Refresh Token Acak 10 menit
    Route::get('/mahasiswa/wait-qr', [QrVerificationController::class, 'showQr'])->name('mahasiswa.qr.wait');
    Route::get('/mahasiswa/qr-status', [QrVerificationController::class, 'checkQrStatus'])->name('mahasiswa.qr.status');
    Route::post('/mahasiswa/qr-refresh', [QrVerificationController::class, 'refreshToken'])->name('mahasiswa.qr.refresh');
    Route::post('/mahasiswa/qr-lock', [QrVerificationController::class, 'lockQr'])->name('mahasiswa.qr.lock');
});

// Route Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Route GET untuk tombol navigasi sidebar agar tidak error 405 Method Not Allowed
    Route::get('/books', [AdminDashboardController::class, 'index'])->name('books.index');
    Route::get('/qr-scanner', [AdminDashboardController::class, 'index'])->name('qr.index');
    Route::get('/visitors', [AdminDashboardController::class, 'index'])->name('visitors.index');
    Route::get('/fines', [AdminDashboardController::class, 'index'])->name('fines.index');

    // Action POST & DELETE
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::post('/scan/verify', [QrScannerController::class, 'verifyScan'])->name('scan.verify');
    Route::post('/scan/manual-check-in', [QrScannerController::class, 'manualCheckIn'])->name('scan.manual-check-in');
    Route::post('/fines/{fine}/pay', [AdminDashboardController::class, 'payFine'])->name('fines.pay');
});

// Route Khusus Mahasiswa (TERKUNCI oleh EnsureQrVerified sampai di-scan admin)
Route::middleware(['auth', 'role:mahasiswa', EnsureQrVerified::class])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::post('/qr-session', [StudentDashboardController::class, 'generateQrSession'])->name('qr.session');
    });

require __DIR__.'/auth.php';