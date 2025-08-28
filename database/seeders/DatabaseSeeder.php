<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'owner',
            'email' => 'owner@example.com',
            'role' => 'owner',
            'password' => Hash::make('password'),

        ]);

        User::factory()->create([
            'name' => 'kasir',
            'email' => 'kasir@example.com',
            'role' => 'kasir',
            'password' => Hash::make('password'),

        ]);
    }
}
