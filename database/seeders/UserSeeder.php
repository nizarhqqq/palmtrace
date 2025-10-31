<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin PalmTrace',
            'email' => 'admin@palmtrace.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'api_key' => Str::random(32),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Regular user - Budi
        User::create([
            'name' => 'Budi',
            'email' => 'budi@palmtrace.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'api_key' => Str::random(32),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Additional users
        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@palmtrace.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'api_key' => Str::random(32),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
