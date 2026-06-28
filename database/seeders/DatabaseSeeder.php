<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'role' => 'admin',
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        // Penghuni 1
        User::firstOrCreate(
            ['email' => 'penghuni1@gmail.com'],
            [
                'role' => 'penghuni',
                'name' => 'Andi Pratama',
                'password' => Hash::make('penghuni123'),
            ]
        );

        // Penghuni 2
        User::firstOrCreate(
            ['email' => 'penghuni2@gmail.com'],
            [
                'role' => 'penghuni',
                'name' => 'Budi Santoso',
                'password' => Hash::make('penghuni123'),
            ]
        );

        // Penghuni 3
        User::firstOrCreate(
            ['email' => 'penghuni3@gmail.com'],
            [
                'role' => 'penghuni',
                'name' => 'Citra Lestari',
                'password' => Hash::make('penghuni123'),
            ]
        );

        // Penghuni 4
        User::firstOrCreate(
            ['email' => 'penghuni4@gmail.com'],
            [
                'role' => 'penghuni',
                'name' => 'Dewi Anggraini',
                'password' => Hash::make('penghuni123'),
            ]
        );

        // Penghuni 5
        User::firstOrCreate(
            ['email' => 'penghuni5@gmail.com'],
            [
                'role' => 'penghuni',
                'name' => 'Eko Saputra',
                'password' => Hash::make('penghuni123'),
            ]
        );
    }
}