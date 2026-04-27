<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AnggotaUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create anggota user
        $anggota = User::firstOrCreate(
            ['email' => 'anggota@example.com'],
            [
                'name' => 'Staff Anggota',
                'password' => Hash::make('password123'),
            ]
        );

        // Assign anggota role
        $anggota->assignRole('anggota');

        $this->command->info('Anggota user created successfully.');
        $this->command->info('Email: anggota@example.com');
        $this->command->info('Password: password123');
    }
}
