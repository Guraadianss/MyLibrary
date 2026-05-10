<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => \Hash::make('password'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \DB::table('users')->insert([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@gmail.com',
            'password' => \Hash::make('password'),
            'role' => 'petugas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
