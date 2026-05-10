<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswas = [
            ['nama' => 'Budi Santoso', 'nis' => '10001', 'kelas' => 'XII', 'jurusan' => 'RPL'],
            ['nama' => 'Ani Wijaya', 'nis' => '10002', 'kelas' => 'XII', 'jurusan' => 'RPL'],
            ['nama' => 'Candra Kirana', 'nis' => '10003', 'kelas' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'Dedi Setiawan', 'nis' => '10004', 'kelas' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'Eka Putri', 'nis' => '10005', 'kelas' => 'X', 'jurusan' => 'MM'],
        ];

        foreach ($siswas as $siswa) {
            \App\Models\Siswa::create($siswa);
        }
    }
}
