<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengembalian;

class PengembalianSeeder extends Seeder
{
    public function run(): void
    {
        Pengembalian::create([
            'peminjaman_id' => 2,
            'tanggal_pengembalian' => now()->subDays(2),
            'terlambat' => 1,
            'denda' => 5000,
            'keterangan' => 'Buku dikembalikan terlambat 1 hari.',
        ]);
    }
}