<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT SESUAI ROLE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($user->role === 'siswa') {
        return redirect('/siswa/dashboard');
    }

    abort(403);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // DATA BUKU
    Route::resource('books', BookController::class);

    // KATEGORI
    Route::resource('categories', CategoryController::class);

    // PEMINJAMAN (Admin View)
    Route::get('/admin/loans', [LoanController::class, 'index'])->name('admin.loans.index');
    Route::post('/admin/loans/{id}/approve', [LoanController::class, 'approve'])->name('admin.loans.approve');
    Route::post('/admin/loans/{id}/reject', [LoanController::class, 'reject'])->name('admin.loans.reject');
    Route::get('/admin/return-requests', [LoanController::class, 'returnRequests'])->name('admin.return-requests');
    Route::post('/loans/{loan}/direct-return', [LoanController::class, 'directReturn'])->name('loans.direct-return');
    Route::post('/admin/loans/{id}/return', [LoanController::class, 'returnBook'])->name('admin.loans.return');

    // PENGEMBALIAN
    Route::get('/admin/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::post('/admin/returns/{loan}', [ReturnController::class, 'process'])->name('returns.process');

    // PEMBAYARAN DENDA (Admin View)
    Route::get('/admin/payments', [PaymentController::class, 'pendingList'])->name('admin.payments.index');
    Route::post('/admin/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('admin.payments.verify');
    Route::post('/admin/payments/cash/{loan}', [PaymentController::class, 'payCash'])->name('admin.payments.cash');

    // MANAJEMEN USER
    Route::resource('users', UserController::class);

    // LOG AKTIVITAS
    Route::get('/activity-logs', function () {
        $logs = \App\Models\ActivityLog::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('activity-logs.index', compact('logs'));
    })->name('activity-logs.index');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');

    // SISWA - DAFTAR BUKU
    Route::get('/siswa/books', [BookController::class, 'index'])->name('siswa.books.index');

    // SISWA - PEMINJAMAN
    Route::get('/siswa/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/siswa/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/siswa/loans', [LoanController::class, 'store'])->name('loans.store');
    
    // SISWA - PEMBAYARAN DENDA
    Route::get('/siswa/payments', [PaymentController::class, 'index'])->name('siswa.payments.index');
    Route::post('/payments/{loan}', [PaymentController::class, 'store'])->name('siswa.payments.store');
    Route::post('/siswa/payments/{loan}/cash', [PaymentController::class, 'payCashUser'])->name('siswa.payments.cash');

    Route::post('/siswa/loans/{loan}/request-return', [LoanController::class, 'requestReturn'])->name('siswa.request-return');

});

require __DIR__.'/auth.php';
