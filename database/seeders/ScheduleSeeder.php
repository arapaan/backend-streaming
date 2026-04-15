<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schedules  = [
            [
                'anime_id' => 4,
                'episode_number' => 13,
                'day_of_week' => 0,
                'air_time' => '01:25',
                'status' => 'sudah_tayang',            
            ],
            [
                'anime_id' => 1,
                'episode_number' => 13,
                'day_of_week' => 0,
                'air_time' => '23:54',
                'status' => 'menunggu',            
            ],
            [
                'anime_id' => 3,
                'episode_number' => 13,
                'day_of_week' => 0,
                'air_time' => '00:00',
                'status' => 'menunggu',            
            ],
        ];

        foreach ($schedules as $schedule) {
            DB::table('schedules')->insert([
                ...$schedule,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
