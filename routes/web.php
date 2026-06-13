<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Model\Buku;

/*
|--------------------------------------------------------------------------
| LANDING & AUTH
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

Route::get('/auth/login', function () {
    return view('auth.login');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('layouts.dashboard');
});

/*
|--------------------------------------------------------------------------
| BUKU
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku/store', [BukuController::class, 'store']);
Route::post('/buku/update/{id}', [BukuController::class, 'update']);
Route::get('/buku/delete/{id}', [BukuController::class, 'destroy']);
Route::get('/laporan/buku', [BukuController::class, 'laporan']);

/*
|--------------------------------------------------------------------------
| ANGGOTA
|--------------------------------------------------------------------------
*/

Route::get('/pelajar', [AnggotaController::class, 'index']);
Route::get('/nonpelajar', [AnggotaController::class, 'index']);

Route::post('/anggota/store', [AnggotaController::class, 'store']);
Route::post('/anggota/update/{id}', [AnggotaController::class, 'update']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'destroy']);

Route::get('/laporan/anggota', [AnggotaController::class, 'laporan']);

/*
|--------------------------------------------------------------------------
| TRANSAKSI (PEMINJAMAN)
|--------------------------------------------------------------------------
*/

Route::get('/transaksi/pelajar', [PeminjamanController::class, 'index']);
Route::get('/transaksi/nonpelajar', [PeminjamanController::class, 'nonpelajar']);

Route::get('/transaksi/pengembalian', [PeminjamanController::class, 'formPengembalian']);
Route::post('/transaksi/pengembalian', [PeminjamanController::class, 'pengembalian']);
/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::get('/laporan/peminjaman', [PeminjamanController::class, 'laporan']);
Route::get('/laporan/denda', [PeminjamanController::class, 'denda']);

/*
|--------------------------------------------------------------------------
| DENDA
|--------------------------------------------------------------------------
*/

Route::get('/transaksi/pengembalian', [PeminjamanController::class, 'formPengembalian']);

Route::post('/transaksi/pengembalian', [PeminjamanController::class, 'pengembalian']);

// ===============================
// HALAMAN ANGGOTA
// ===============================

// Form Pelajar
Route::get('/pelajar', function () {
    return view('database.pelajar');
})->name('pelajar');

// Form Non Pelajar
Route::get('/nonpelajar', function () {
    return view('database.nonpelajar');
})->name('non pelajar');

// ===============================
// CRUD ANGGOTA
// ===============================

// Tampil Data
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');

// Simpan Data
Route::post('/anggota/store', [AnggotaController::class, 'store'])->name('anggota.store');

// Update Data
Route::put('/anggota/update/{id}', [AnggotaController::class, 'update'])->name('anggota.update');

// Hapus Data
Route::delete('/anggota/delete/{id}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

// Laporan
Route::get('/laporan/anggota', [AnggotaController::class, 'laporan'])->name('laporan.anggota');

/*
|--------------------------------------------------------------------------
| PEMINJAMAN
|--------------------------------------------------------------------------
*/

// Form Peminjaman Pelajar
Route::get('/transaksi/pelajar', [PeminjamanController::class, 'index'])
    ->name('peminjaman.pelajar');

// Form Peminjaman Non Pelajar
Route::get('/transaksi/nonpelajar', [PeminjamanController::class, 'nonpelajar'])
    ->name('peminjaman.nonpelajar');

// Simpan Peminjaman
Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])
    ->name('peminjaman.store');

// Update Peminjaman
Route::put('/peminjaman/update/{id}', [PeminjamanController::class, 'update'])
    ->name('peminjaman.update');

// Hapus Peminjaman
Route::delete('/peminjaman/delete/{id}', [PeminjamanController::class, 'destroy'])
    ->name('peminjaman.destroy');

// Cetak Laporan Peminjaman
Route::get('/laporan/peminjaman/cetak', [PeminjamanController::class, 'cetak'])
    ->name('laporan.peminjaman.cetak');


/*
|--------------------------------------------------------------------------
| LAPORAN PEMINJAMAN
|--------------------------------------------------------------------------
*/

Route::get('/laporan/peminjaman', [PeminjamanController::class, 'laporan'])
    ->name('laporan.peminjaman');


/*
|--------------------------------------------------------------------------
| LAPORAN DENDA
|--------------------------------------------------------------------------
*/

Route::get('/laporan/denda', [PeminjamanController::class, 'denda'])
    ->name('laporan.denda');

// Bayar Denda
Route::put('/denda/bayar/{id}', [PeminjamanController::class, 'bayarDenda'])
    ->name('denda.bayar');


/*
|--------------------------------------------------------------------------
| PENGEMBALIAN
|--------------------------------------------------------------------------
*/

// Form Pengembalian
Route::get('/pengembalian', [PeminjamanController::class, 'formPengembalian'])
    ->name('pengembalian.form');

// Proses Pengembalian
Route::post('/pengembalian', [PeminjamanController::class, 'pengembalian'])
    ->name('pengembalian.proses');


    