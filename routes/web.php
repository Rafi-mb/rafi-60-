<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;


// Landing page (HALAMAN AWAL)
Route::get('/', function () {
    return view('landingpage'); 
})->name('home');

// ======================
// ADMIN ROUTES
// ======================
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Buku
    Route::get('/buku', [AdminController::class, 'bukuIndex'])->name('buku.index');
    Route::get('/buku/create', [AdminController::class, 'bukuCreate'])->name('buku.create');
    Route::post('/buku', [AdminController::class, 'bukuStore'])->name('buku.store');
    Route::get('/buku/{id}/edit', [AdminController::class, 'bukuEdit'])->name('buku.edit');
    Route::put('/buku/{id}', [AdminController::class, 'bukuUpdate'])->name('buku.update');
    Route::delete('/buku/{id}', [AdminController::class, 'bukuDestroy'])->name('buku.destroy');

    // Siswa
    Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('siswa.index');
    Route::get('/siswa/create', [AdminController::class, 'siswaCreate'])->name('siswa.create');
    Route::post('/siswa', [AdminController::class, 'siswaStore'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [AdminController::class, 'siswaEdit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [AdminController::class, 'siswaUpdate'])->name('siswa.update');
    Route::delete('/siswa/{id}', [AdminController::class, 'siswaDestroy'])->name('siswa.destroy');

    // Transaksi
    Route::get('/transaksi', [AdminController::class, 'transaksiIndex'])->name('transaksi.index');
    Route::get('/transaksi/create', [AdminController::class, 'transaksiCreate'])->name('transaksi.create');
    Route::post('/transaksi', [AdminController::class, 'transaksiStore'])->name('transaksi.store');
    Route::put('/transaksi/{id}/kembali', [AdminController::class, 'transaksiKembali'])->name('transaksi.kembali');
    Route::put('/transaksi/{id}/approve', [AdminController::class, 'transaksiApprove'])->name('transaksi.approve');
    Route::put('/transaksi/{id}/reject', [AdminController::class, 'transaksiReject'])->name('transaksi.reject');
});

// ======================
// SISWA ROUTES
// ======================
Route::prefix('siswa')->name('siswa.')->middleware('auth:siswa')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/buku', [SiswaController::class, 'bukuIndex'])->name('buku.index');
    Route::post('/buku/{id}/pinjam', [SiswaController::class, 'pinjamBuku'])->name('buku.pinjam');
    Route::get('/riwayat', [SiswaController::class, 'riwayatPinjaman'])->name('riwayat');
});

// ======================
// AUTH ROUTES
// ======================
require __DIR__.'/auth.php';