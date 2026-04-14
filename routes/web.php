<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SiswaController;

/*
|--------------------------------------------------------------------------
| DEFAULT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('/landing');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (KHUSUS ADMIN)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('books', BookController::class);
    Route::get('/admin/dashboard{id}', [BookController::class, 'show'])
        ->name('admin.books.show');
    Route::resource('members', MemberController::class);

    Route::get('/loans', [LoanController::class, 'index'])
        ->name('loans.index');

    Route::get('/loans/create', [LoanController::class, 'create'])
        ->name('loans.create');

    Route::post('/loans', [LoanController::class, 'store'])
        ->name('loans.store');

    Route::post('/loans/{id}/return', [LoanController::class, 'returnBook'])
        ->name('loans.return');

    Route::get('/admin/transaksi', [LoanController::class, 'transaksi'])
        ->name('admin.transaksi');

    Route::post('/admin/transaksi/{id}/setujui', [LoanController::class, 'setujui'])
        ->name('admin.transaksi.setujui');

    Route::post('/admin/transaksi/{id}/tolak', [LoanController::class, 'tolak'])
        ->name('admin.transaksi.tolak');
});

/*
|--------------------------------------------------------------------------
| SISWA (KHUSUS SISWA)
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')->middleware('auth')->name('siswa.')->group(function () {

    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [SiswaController::class, 'katalog'])->name('katalog');

    // TRANSAKSI
    Route::get('/peminjaman', [SiswaController::class, 'peminjaman'])->name('peminjaman');
    Route::get('/pengembalian', [SiswaController::class, 'pengembalian'])->name('pengembalian');

    Route::post('/pinjam/{id}', [SiswaController::class, 'pinjam'])->name('pinjam');
    Route::post('/kembali/{id}', [LoanController::class, 'kembali'])->name('kembali');
});