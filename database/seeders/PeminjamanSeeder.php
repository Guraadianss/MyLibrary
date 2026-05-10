<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $peminjamans = [
            ['siswa_id' => 1, 'buku_id' => 1, 'user_id' => 2, 'tanggal_pinjam' => '2024-02-01', 'tanggal_kembali' => null, 'status' => 'dipinjam'],
            ['siswa_id' => 2, 'buku_id' => 2, 'user_id' => 2, 'tanggal_pinjam' => '2024-02-02', 'tanggal_kembali' => '2024-02-05', 'status' => 'dikembalikan'],
            ['siswa_id' => 3, 'buku_id' => 3, 'user_id' => 2, 'tanggal_pinjam' => '2024-02-03', 'tanggal_kembali' => null, 'status' => 'dipinjam'],
            ['siswa_id' => 4, 'buku_id' => 4, 'user_id' => 2, 'tanggal_pinjam' => '2024-02-04', 'tanggal_kembali' => null, 'status' => 'dipinjam'],
            ['siswa_id' => 5, 'buku_id' => 5, 'user_id' => 2, 'tanggal_pinjam' => '2024-02-05', 'tanggal_kembali' => '2024-02-10', 'status' => 'dikembalikan'],
        ];

        foreach ($peminjamans as $peminjaman) {
            \App\Models\Peminjaman::create($peminjaman);
        }
    }
}
