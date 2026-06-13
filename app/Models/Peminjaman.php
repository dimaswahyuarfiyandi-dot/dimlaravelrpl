<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // Nama tabel
    protected $table = 'peminjaman';

    // Field yang boleh diisi
    protected $fillable = [
        'no_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah',
        'denda',
        'status_denda',
        'no_anggota',
        'kode_buku',
        'kode_petugas',
        'status'
    ];

    // =========================
    // RELASI KE BUKU
    // =========================
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'kode_buku', 'kode_buku');
    }

    // =========================
    // RELASI KE ANGGOTA
    // =========================
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'no_anggota', 'no_anggota');
    }
}