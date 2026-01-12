<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // Tambahkan ini jika ingin cara yang lebih kuat

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // OPSIONAL: Jika ingin tetap mengosongkan tabel dengan aman dari Foreign Key
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // Membuat akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Membuat akun Mahasiswa
        User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);
    }
}