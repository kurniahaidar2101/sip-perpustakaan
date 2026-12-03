<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@perpus.ac.id',
            'password' => Hash::make('123'),
            'role'     => 'superadmin',
        ]);

        // 2. Akun Staf Perpustakaan
        User::create([
            'name'     => 'Staf Perpus',
            'email'    => 'staf@perpus.ac.id',
            'password' => Hash::make('123'),
            'role'     => 'staf',
        ]);

        // 3. Akun Mahasiswa
        User::create([
            'name'     => 'Mahasiswa',
            'email'    => 'mahasiswa@perpus.ac.id',
            'password' => Hash::make('123'),
            'role'     => 'mahasiswa',
        ]);
    }
}