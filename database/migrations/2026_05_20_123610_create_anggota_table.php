<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {

            $table->id();

            // Data umum
            $table->string('no_anggota')->unique();
            $table->string('jenis');

            // Data pelajar
            $table->string('nim')->nullable();
            $table->string('nama');
            $table->string('ttl')->nullable();
            $table->string('sekolah')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('telp1')->nullable();
            $table->string('telp2')->nullable();
            $table->date('tanggal_daftar')->nullable();
            $table->string('nama_ortu')->nullable();
            $table->text('alamat_ortu')->nullable();
            $table->string('telp_ortu')->nullable();


            //Data Non Pelajar
            $table->string('nik')->nullable();          // Non Pelajar
            $table->string('nim')->nullable();          // Pelajar
            $table->string('nama');
            $table->string('ttl')->nullable();
            $table->string('sekolah')->nullable();      // Asal Sekolah
            $table->text('alamat')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('telp1')->nullable();
            $table->string('telp2')->nullable();
            $table->date('tanggal_daftar')->nullable();

            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};