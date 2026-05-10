<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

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
| DATABASE
|--------------------------------------------------------------------------
*/

Route::get('/pelajar', function () {
    return view('database.pelajar');
});

Route::get('/nonpelajar', function () {
    return view('database.nonpelajar');
});

Route::get('/buku', function () {
    return view('database.buku');
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/petugas', function () {
    return view('petugas');
});

Route::get('/aturanmain', function () {
    return view('aturanmain');
});
/*
|--------------------------------------------------------------------------
| PEMINJAMAN
|--------------------------------------------------------------------------
*/

Route::get('/transaksi/pelajar', function () {
    return view('transaksi.pelajar');
});

Route::get('/transaksi/nonpelajar', function () {
    return view('transaksi.nonpelajar');
});

Route::get('/transaksi/pengembalian', function () {
    return view('transaksi.pengembalian');
});

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::get('/laporan/buku', function () {
    return view('laporan.buku');
});

Route::get('/laporan/anggota', function () {
    return view('laporan.anggota');
});

Route::get('/laporan/peminjaman', function () {
    return view('laporan.peminjaman');
});

Route::get('/laporan/denda', function () {
    return view('laporan.denda');
});