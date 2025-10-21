<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel anggota.
     */
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();                             // Primary key
            $table->string('nama');                   // Nama lengkap anggota
            $table->string('nim')->unique();          // NIM atau ID anggota unik
            $table->string('kelas');                  // Kelas atau jurusan
            $table->string('no_hp')->nullable();      // Nomor HP (opsional)
            $table->string('alamat')->nullable();     // Alamat anggota
            $table->string('email')->nullable();      // Email anggota (opsional)
            $table->string('foto')->nullable();       // Foto profil (opsional)
            $table->timestamps();                     // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel anggota).
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
