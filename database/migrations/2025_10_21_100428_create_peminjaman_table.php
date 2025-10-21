<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel peminjaman.
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();                                                // Primary key
            $table->foreignId('anggota_id')->constrained('anggota')      // Relasi ke tabel anggota
                  ->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('buku')            // Relasi ke tabel buku
                  ->onDelete('cascade');
            $table->date('tanggal_pinjam');                              // Tanggal buku dipinjam
            $table->date('tanggal_kembali')->nullable();                 // Tanggal pengembalian (kalau sudah dikembalikan)
            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam'); // Status peminjaman
            $table->integer('lama_pinjam')->nullable();                  // Lama pinjam (opsional)
            $table->timestamps();                                        // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel peminjaman).
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
