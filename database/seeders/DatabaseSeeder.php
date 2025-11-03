<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Desactivamos temporalmente los 'mass assignment'
        // Model::unguard();

        // Llamamos a los seeders en el orden correcto
        $this->call([
            NegocioSeeder::class,
            MenuItemSeeder::class,
            UserSeeder::class,
            CheckoutDataSeeder::class,
        ]);

        // Model::reguard();
    }
}