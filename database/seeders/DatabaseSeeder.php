<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@airbnb.com'],
            [
                'name' => 'System Superadmin',
                'password' => Hash::make('@Password'),
                'role' => 'superadmin',
                'status' => 'active',
            ]
        );
    }
}
