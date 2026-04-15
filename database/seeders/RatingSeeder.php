<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ratings = [
            ['user_id' => 1, 'anime_id' => 1, 'score' => 7.90, 'rated_at' => now()],
            ['user_id' => 1, 'anime_id' => 2, 'score' => 8.50, 'rated_at' => now()],
            ['user_id' => 1, 'anime_id' => 3, 'score' => 8.00, 'rated_at' => now()],
            ['user_id' => 1, 'anime_id' => 4, 'score' => 7.90, 'rated_at' => now()],
            ['user_id' => 1, 'anime_id' => 5, 'score' => 7.80, 'rated_at' => now()],
            ['user_id' => 1, 'anime_id' => 6, 'score' => 8.23, 'rated_at' => now()],
        ];

        foreach ($ratings as $rating) {
            DB::table('ratings')->insert([
                ...$rating,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
