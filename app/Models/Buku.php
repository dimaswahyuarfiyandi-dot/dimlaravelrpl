<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // ✅ WAJIB karena nama tabel kamu "buku" bukan "bukus"
    protected $table = 'buku';

    // ✅ WAJIB biar bisa insert & update
    protected $fillable = [
        'kode_buku',
        'no_udc',
        'no_reg',
        'judul',
        'penerbit',
        'pengarang',
        'tahun_terbit',
        'kota_terbit',
        'bahasa',
        'edisi',
        'deskripsi',
        'isbn',
        'jumlah_eksempler',
        'subjek_utama',
        'subjek_tambahan',
    ];
}