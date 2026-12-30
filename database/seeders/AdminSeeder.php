<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    // Membuat akun administrator pertama ANTEA.
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@antea.com'],
            [
                'name' => 'Administrator ANTEA',
                'password' => Hash::make('AdminAntea123!'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}