<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EpisodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 6) as $animeId) {
            $totalEps = $animeId === 5 ? 11 : 12;
            foreach (range(1, $totalEps) as $epNum) {
                DB::table('episodes')->insert([
                    'anime_id' => $animeId,
                    'episode_number' => $epNum,
                    'title' => 'Episode' . $epNum,
                    'video_url' => "https://example.com/videos/anime{$animeId}/ep{$epNum}.mp4",
                    'duration_seconds' => 1380,
                    'aired_at' => now()->subWeeks(13 - $epNum),
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }
}
