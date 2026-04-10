<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Seed Kategori
        $kategoris = ['Kebersihan', 'Kerusakan', 'Keamanan', 'Fasilitas', 'Lainnya'];
        foreach ($kategoris as $kat) {
            Kategori::create(['ket_kategori' => $kat]);
        }

        // Seed Siswa
        $siswas = [
            ['nis' => 1001, 'kelas' => 'XII RPL 1', 'password' => Hash::make('siswa123')],
            ['nis' => 1002, 'kelas' => 'XII RPL 2', 'password' => Hash::make('siswa123')],
            ['nis' => 1003, 'kelas' => 'XI RPL 1', 'password' => Hash::make('siswa123')],
        ];
        foreach ($siswas as $s) {
            Siswa::create($s);
        }
    }
}
