<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => now()->subDays(5),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
            'lama_pinjam' => 7,
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDays(2),
            'status' => 'kembali',
            'lama_pinjam' => 8,
        ]);

        Peminjaman::create([
            'anggota_id' => 3,
            'buku_id' => 3,
            'tanggal_pinjam' => now()->subDays(3),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
            'lama_pinjam' => 5,
        ]);
    }
}