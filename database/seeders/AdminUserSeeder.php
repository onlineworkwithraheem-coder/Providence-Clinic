<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@clinic.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);

        // Create a sample client user
        User::create([
            'name' => 'Client User',
            'email' => 'client@clinic.com',
            'password' => Hash::make('password'),
            'user_type' => 'client',
        ]);
    }
}