<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        Anggota::create([
            'nama' => 'Lilian Tasya',
            'nim' => '220501001',
            'kelas' => 'Informatika A',
            'no_hp' => '081234567111',
            'alamat' => 'Banda Aceh',
            'email' => 'tasya@example.com',
            'foto' => 'tasya.jpg',
        ]);

        Anggota::create([
            'nama' => 'Rizki Maulana',
            'nim' => '220501002',
            'kelas' => 'Informatika B',
            'no_hp' => '081234567222',
            'alamat' => 'Aceh Besar',
            'email' => 'rizki@example.com',
            'foto' => 'rizki.jpg',
        ]);

        Anggota::create([
            'nama' => 'Aulia Ramadhan',
            'nim' => '220501003',
            'kelas' => 'Sistem Informasi',
            'no_hp' => '081234567333',
            'alamat' => 'Lhokseumawe',
            'email' => 'aulia@example.com',
            'foto' => 'aulia.jpg',
        ]);
    }
}