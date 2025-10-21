<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel pengembalian.
     */
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();                                                  // Primary key
            $table->foreignId('peminjaman_id')->constrained('peminjaman')  // Relasi ke tabel peminjaman
                  ->onDelete('cascade');
            $table->date('tanggal_pengembalian');                          // Tanggal buku dikembalikan
            $table->integer('terlambat')->default(0);                      // Jumlah hari keterlambatan
            $table->integer('denda')->default(0);                          // Jumlah denda (misal per hari)
            $table->text('keterangan')->nullable();                        // Catatan tambahan (opsional)
            $table->timestamps();                                          // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel pengembalian).
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
