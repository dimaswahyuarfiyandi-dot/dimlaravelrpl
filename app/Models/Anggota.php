<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    // Nama tabel
    protected $table = 'anggota';

    // Jika tabel tidak menggunakan created_at dan updated_at
    public $timestamps = false;

    // Field yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'no_anggota',
        'nim',
        'nama',
        'ttl',
        'sekolah',
        'alamat',
        'kode_pos',
        'telp1',
        'telp2',
        'tanggal_daftar',
        'nama_ortu',
        'alamat_ortu',
        'telp_ortu',

        // Khusus Non Pelajar
        'pekerjaan',
        'telp',

        // Jenis anggota
        'jenis'
    ];

    // ==========================
    // RELASI KE PEMINJAMAN
    // ==========================
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'no_anggota', 'no_anggota');
    }
}