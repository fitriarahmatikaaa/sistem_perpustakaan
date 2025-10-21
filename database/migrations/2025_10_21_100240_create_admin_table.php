<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel admin.
     */
    public function up(): void
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->id();                               // Primary key
            $table->string('nama');                     // Nama lengkap admin
            $table->string('email')->unique();          // Email unik (buat login)
            $table->string('password');                 // Password terenkripsi
            $table->string('no_hp')->nullable();        // Nomor HP (opsional)
            $table->string('alamat')->nullable();       // Alamat (opsional)
            $table->string('foto')->nullable();         // Foto profil (opsional)
            $table->timestamps();                       // created_at & updated_at
        });
    }

    /**
     * Balikkan migrasi (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};
