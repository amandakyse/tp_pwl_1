<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReturnSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            DB::table('returns')->insert([
                'loan_detail_id' => rand(1, 50),
                'charge' => rand(0, 1), // 0 = tidak denda, 1 = kena denda
                'amount' => rand(1000, 10000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}