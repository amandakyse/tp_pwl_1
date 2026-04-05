<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Import semua seeder
use Database\Seeders\UserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\BookshelfSeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\LoanSeeder;
use Database\Seeders\LoanDetailSeeder;
use Database\Seeders\ReturnSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            BookshelfSeeder::class,
            BookSeeder::class,
            LoanSeeder::class,
            LoanDetailSeeder::class,
            ReturnSeeder::class,
        ]);
    }
}