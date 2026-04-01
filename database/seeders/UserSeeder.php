<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat Akun Administrator
        User::create([
            'Username' => 'admin_utama',
            'NamaLengkap' => 'Administrator Perpustakaan',
            'email' => 'admin@bacaaja.com',
            'password' => Hash::make('password123'), // Passwordnya adalah: password123
            'Alamat' => 'Jl. Pusat Ilmu No. 1',
            'role' => 'administrator',
        ]);

        // Membuat Akun Petugas
        User::create([
            'Username' => 'petugas_jaga',
            'NamaLengkap' => 'Petugas Perpustakaan',
            'email' => 'petugas@bacaaja.com',
            'password' => Hash::make('password123'), // Passwordnya adalah: password123
            'Alamat' => 'Jl. Literasi No. 2',
            'role' => 'petugas',
        ]);
    }
}