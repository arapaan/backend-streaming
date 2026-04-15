<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AnimeGenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            1 => [4, 7],
            2 => [1, 5],
            3 => [1, 6, 9],
            4 => [1, 2, 9],
            5 => [1, 3, 9],
            6 => [1, 2, 5],
        ];

        foreach ($data as $animeId => $genreIds) {
            foreach ($genreIds as $genreId) {
                DB::table('anime_genres')->insert([                    
                    'anime_id'   => $animeId,
                    'genre_id'   => $genreId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
