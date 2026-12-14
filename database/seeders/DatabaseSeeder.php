<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the site content. No user is created here: create the first
     * back-office account with `php artisan make:filament-user`.
     */
    public function run(): void
    {
        $this->call(ContentSeeder::class);
    }
}
