<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GenreSeeder::class,
            animeSeeder::class,
            AnimeGenreSeeder::class,
            EpisodeSeeder::class,
            ScheduleSeeder::class,
            WatchHistorySeeder::class,
            RatingSeeder::class,
            CommentSeeder::class,
            FriendshipSeeder::class,
        ]);
    }
}
