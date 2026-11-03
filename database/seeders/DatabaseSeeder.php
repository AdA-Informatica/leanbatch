<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Maak eerst testaccounts aan en koppel daarna de recepten.
        $this->call([
            AccountSeeder::class,
            TagSeeder::class,
            RecipeSeeder::class
        ]);
    }
}
