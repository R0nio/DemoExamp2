<?php

namespace Database\Seeders;

use App\Models\Furnitures;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Furnitures::create(['title' => 'Табурет', 'price' => '500']);
        Furnitures::create(['title' => 'Стул', 'price' => '1500']);
        Furnitures::create(['title' => 'Кресло', 'price' => '3000']);
        Furnitures::create(['title' => 'Диван', 'price' => '10000']);

        User::create([
            'name' => 'Admin',
            'middlename' => 'Admin',
            'lastname' => 'Admin',
            'email' => 'admin@admin',
            'login' => 'admin',
            'password' => 'admin2025',
            'tel' => '7(999)-999-99-99',
            'role' => 'admin',
        ]);
    }
}
