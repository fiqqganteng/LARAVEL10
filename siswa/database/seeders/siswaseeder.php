<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Siswa::create([
            'nama' => 'Sendi',
            'kelas' => 'XII RPL 1',
        ]);

        Siswa::create([
            'nama' => 'Rizki',
            'kelas' => 'XII RPL 1',
        ]);

        Siswa::create([
            'nama' => 'Taufiq',
            'kelas' => 'XII RPL 1',
        ]);
    }
}
