<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class animeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $animes = [
            [
                'title'             => 'Kusuriya no Hitorigoto',
                'title_alt'         => 'The Apothecary Diaries',
                'description'       => 'Seorang gadis apoteker yang bekerja di istana kekaisaran memecahkan berbagai misteri.',
                'cover_url'         => 'covers/kusuriya.jpg',
                'banner_url'        => 'banners/kusuriya.jpg',
                'rating'            => 7.90,
                'status'            => 'ongoing',
                'total_episodes'    => 24,
                'type'              => 'TV',
                'year'              => 2024,
            ],
            [
                'title'             => 'Yuusha-kei ni Shoukan Sareta',
                'title_alt'         => 'Sentenced to Be a Hero',
                'description'       => 'Seorang pahlawan yang dikutuk harus menjalani berbagai misi berbahaya.',
                'cover_url'         => 'covers/yuusha.jpg',
                'banner_url'        => 'banners/yuusha.jpg',
                'rating'            => 8.50,
                'status'            => 'ongoing',
                'total_episodes'    => 12,
                'type'              => 'TV',
                'year'              => 2025,
            ],
            [
                'title'             => 'Dr. Stone Season 3',
                'title_alt'         => 'Dr. Stone: New World',
                'description'       => 'Senku dan kawan-kawan melanjutkan misi membangun kembali peradaban.',
                'cover_url'         => 'covers/drstone.jpg',
                'banner_url'        => 'drstone.jpg',
                'rating'            => 8.50,
                'status'            => 'ongoing',
                'total_episodes'    => 12,
                'type'              => 'TV',
                'year'              => 2025,
            ],
            [
                'title'             => 'Gachiakuta',
                'title_alt'         => 'Gachiakuta',
                'description'       => 'Seorang pemuda yang dibuang ke tempat sampah raksasa berjuang untuk bertahan hidup.',
                'cover_url'         => 'covers/gachiakuta.jpg',
                'banner_url'        => 'banners/gachiakuta.jpg',
                'rating'            => 8.50,
                'status'            => 'ongoing',
                'total_episodes'    => 12,
                'type'              => 'TV',
                'year'              => 2025,
            ],
            [
                'title'             => 'Sakamoto days',
                'title_alt'         => 'Sakamoto days',
                'description'       => 'Mantan pembunuh bayaran terbaik kini hidup damai sebagai pemilik toko, hingga masa lalunya mengejarnya.',
                'cover_url'         => 'covers/sakamoto.jpg',
                'banner_url'        => 'banners/sakamoto.jpg',
                'rating'            => 7.80,
                'status'            => 'ongoing',
                'total_episodes'    => 11,
                'type'              => 'TV',
                'year'              => 2025,
            ],
            [
                'title'          => 'Tate no Yuusha no Nariagari Season 2',
                'title_alt'      => 'The Rising of the Shield Hero Season 2',
                'description'    => 'Naofumi dan kawan-kawan menghadapi ancaman baru di dunia lain.',
                'cover_url'      => 'covers/shield-hero.jpg',
                'banner_url'     => 'banners/shield-hero.jpg',
                'rating'         => 8.23,
                'status'         => 'completed',
                'total_episodes' => 12,
                'type'           => 'TV',
                'year'           => 2024,
            ],
        ];

        foreach ($animes as $anime) {
            DB::table('animes')->insert([                
                ... $anime,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
