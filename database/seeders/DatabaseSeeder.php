<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Vero',
            'email' => 'admin@vero.com',
            'password' => bcrypt('password'), // password
            'role' => 'admin',
        ]);

        // Regular User
        User::create([
            'name' => 'Test User',
            'email' => 'user@vero.com',
            'password' => bcrypt('password'), // password
            'role' => 'user',
        ]);
    }
}
