<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel buku.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();                              // Primary key
            $table->string('judul');                   // Judul buku
            $table->string('pengarang');               // Nama pengarang
            $table->string('penerbit');                // Nama penerbit
            $table->year('tahun_terbit');              // Tahun terbit buku
            $table->integer('jumlah');                 // Jumlah stok buku
            $table->string('kategori')->nullable();    // Kategori buku (opsional)
            $table->string('rak')->nullable();         // Lokasi rak (opsional)
            $table->string('cover')->nullable();       // Path foto cover buku (opsional)
            $table->timestamps();                      // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel buku).
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
