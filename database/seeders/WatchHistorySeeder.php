<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WatchHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $histories = [
            [
                'user_id'           => 1,
                'episode_id'        => 1,
                'anime_id'          => 4,
                'watched_seconds'   => 206,
                'total_seconds'     => 780,
                'last_watched_at'   => '2026-04-03',
            ],
            [
                'user_id'           => 1,
                'episode_id'        => 3,
                'anime_id'          => 6,
                'watched_seconds'   => 669,
                'total_seconds'     => 1420,
                'last_watched_at'   => '2026-03-30',
            ],
            [
                'user_id'           => 1,
                'episode_id'        => 2,
                'anime_id'          => 1,
                'watched_seconds'   => 210,
                'total_seconds'     => 1372,
                'last_watched_at'   => '2026-03-30',
            ],
        ];

        foreach ($histories as $history) {
            DB::table('watch_histories')->insert([
                ...$history,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
