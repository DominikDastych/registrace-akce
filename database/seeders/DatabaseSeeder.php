<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Hlavní seeder – spouští se příkazem php artisan db:seed (nebo migrate --seed). */
    public function run(): void
    {
        $this->call(EventSeeder::class);
    }
}
