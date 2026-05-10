<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Fiksi', 'keterangan' => 'Buku cerita fiksi, novel, dan cerpen.'],
            ['nama_kategori' => 'Edukasi', 'keterangan' => 'Buku pelajaran dan ilmu pengetahuan.'],
            ['nama_kategori' => 'Teknologi', 'keterangan' => 'Buku tentang komputer dan teknologi.'],
        ];

        foreach ($kategoris as $kategori) {
            \App\Models\Kategori::create($kategori);
        }
    }
}
