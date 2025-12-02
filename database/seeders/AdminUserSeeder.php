<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Cek apakah sudah ada admin dengan email tertentu
        $email = 'admin@game-store.com';
        if (!User::where('email', $email)->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => $email,
                'password' => Hash::make('password123'), // Gantilah sesuai kebutuhan
                'role' => 'admin',
            ]);
        }
    }
}
