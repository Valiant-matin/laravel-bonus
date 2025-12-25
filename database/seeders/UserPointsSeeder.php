<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserPointsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_points')->insert([
            'user_id' => 1,
            'points' => 100,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
