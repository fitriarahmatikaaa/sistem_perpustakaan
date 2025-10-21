<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'judul' => 'Laravel untuk Pemula',
            'pengarang' => 'Ahmad Fauzi',
            'penerbit' => 'Informatika Press',
            'tahun_terbit' => 2023,
            'jumlah' => 10,
            'kategori' => 'Pemrograman',
            'rak' => 'A1',
            'cover' => 'laravel.jpg',
        ]);

        Buku::create([
            'judul' => 'Dasar-Dasar Database',
            'pengarang' => 'Budi Santoso',
            'penerbit' => 'Tech Book',
            'tahun_terbit' => 2022,
            'jumlah' => 8,
            'kategori' => 'Database',
            'rak' => 'A2',
            'cover' => 'database.jpg',
        ]);

        Buku::create([
            'judul' => 'Kecerdasan Buatan',
            'pengarang' => 'Rina Wijaya',
            'penerbit' => 'Smart Media',
            'tahun_terbit' => 2021,
            'jumlah' => 5,
            'kategori' => 'AI',
            'rak' => 'A3',
            'cover' => 'ai.jpg',
        ]);
    }
}