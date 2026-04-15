<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'Blue',
                'email' => 'blue@example.com',
                'password' => Hash::make('password'),
                'avatar_url' => 'profile.jpg',
                'watch_minutes' => 4601,
                'comment_count' => 0,
                'freind_count' => 1,
                'joined_at' => now()->subMonths(13),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'Red',
                'email' => 'red@example.com',
                'password' => Hash::make('password'),
                'avatar_url' => 'profile1.jpg',
                'watch_minutes' => 4601,
                'comment_count' => 0,
                'freind_count' => 1,
                'joined_at' => now()->subMonths(13),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
