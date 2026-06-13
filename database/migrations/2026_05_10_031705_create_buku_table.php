<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();

            $table->string('kode_buku')->unique();
            $table->string('no_udc')->nullable();
            $table->string('no_reg')->nullable();
            $table->string('judul');
            $table->string('penerbit')->nullable();
            $table->string('pengarang')->nullable();
            $table->string('tahun_terbit')->nullable();
            $table->string('kota_terbit')->nullable();
            $table->string('bahasa')->nullable();
            $table->string('edisi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('isbn')->nullable();
            $table->integer('jumlah_eksempler')->default(0);
            $table->string('subjek_utama')->nullable();
            $table->string('subjek_tambahan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};