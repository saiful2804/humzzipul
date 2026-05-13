<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
        ]);
        
        // Create default user for testing
        \App\Models\User::create([
            'name' => 'Test User',
            'email' => 'test@humzz.com',
            'password' => bcrypt('password'),
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 123, Jakarta'
        ]);
    }
}