<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FriendshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('friendships')->insert([
            'user_id'       => 1,
            'friend_id'     => 2,
            'status'        => 'accepted',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }
}
