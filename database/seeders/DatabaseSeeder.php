<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123')
        ]);

        // Create Siswa
        Siswa::create([
            'nama_siswa' => 'John Doe',
            'username' => 'john',
            'kelas'=> 'XII RPL 2',
            'password' => Hash::make('siswa123')
        ]);

        // Create Buku
        Buku::create([
            'judul' => 'Pemrograman Web',
            'pengarang' => 'Andi',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2020,
            'stok' => 5
        ]);

        Buku::create([
            'judul' => 'Database MySQL',
            'pengarang' => 'Budi',
            'penerbit' => 'Andi Publisher',
            'tahun_terbit' => 2021,
            'stok' => 3
        ]);
    }
}