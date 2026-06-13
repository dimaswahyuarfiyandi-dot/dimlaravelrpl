<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->string('no_pinjam')->unique();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');

            $table->integer('jumlah')->default(1);

            $table->integer('denda')->default(0);
            $table->string('status_denda')->default('belum');

            // Relasi
            $table->string('no_anggota');
            $table->string('kode_buku');
            $table->string('kode_petugas')->nullable();

            $table->string('status')->default('dipinjam');

            $table->timestamps();

            // Foreign Key
            $table->foreign('no_anggota')
                  ->references('no_anggota')
                  ->on('anggota')
                  ->onDelete('cascade');

            $table->foreign('kode_buku')
                  ->references('kode_buku')
                  ->on('buku')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};