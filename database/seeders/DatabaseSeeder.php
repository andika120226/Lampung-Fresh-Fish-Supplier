<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Andika',
            'email' => 'andika@admin.com',
            'password' => Hash::make('120226'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Bandar Lampung, Indonesia',
        ]);

        // Optional: Create test customer
        User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081298765432',
            'address' => 'Jl. Raya Bandar Lampung',
        ]);
    }
}
