<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bukus = [
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun_terbit' => 2005, 'kategori_id' => 1, 'stok' => 10],
            ['judul' => 'Bumi', 'penulis' => 'Tere Liye', 'tahun_terbit' => 2014, 'kategori_id' => 1, 'stok' => 5],
            ['judul' => 'Matematika XII', 'penulis' => 'Kemendikbud', 'tahun_terbit' => 2018, 'kategori_id' => 2, 'stok' => 20],
            ['judul' => 'Belajar Laravel 11', 'penulis' => 'John Doe', 'tahun_terbit' => 2024, 'kategori_id' => 3, 'stok' => 15],
            ['judul' => 'Jaringan Komputer', 'penulis' => 'Jane Smith', 'tahun_terbit' => 2021, 'kategori_id' => 3, 'stok' => 8],
        ];

        foreach ($bukus as $buku) {
            \App\Models\Buku::create($buku);
        }
    }
}
