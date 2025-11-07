<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Default',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Pegawai
        User::updateOrCreate(
            ['email' => 'pegawai@example.com'],
            [
                'name' => 'Pegawai Default',
                'password' => Hash::make('password'),
                'role' => 'pegawai',
            ]
        );

        // User biasa
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Default',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Pelanggan
        User::updateOrCreate(
            ['email' => 'pelanggan@example.com'],
            [
                'name' => 'Pelanggan Default',
                'password' => Hash::make('password'),
                'role' => 'pelanggan',
            ]
        );
    }
}
