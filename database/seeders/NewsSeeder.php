<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsItems = [
            [
                'title' => 'A JOURNEY OF TRANSFORMATION',
                'slug' => Str::slug('A JOURNEY OF TRANSFORMATION'),
                'content' => 'At HOCAN, we count it a great privilege to walk alongside lives being transformed. Touching lives and witnessing restoration is our greatest joy. We proudly…',
                'published_at' => '2025-12-12 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'EMPOWERING SURVIVORS THROUGH EDUCATION',
                'slug' => Str::slug('EMPOWERING SURVIVORS THROUGH EDUCATION'),
                'content' => 'We revive dreams through education and empower their future.',
                'published_at' => '2025-12-12 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'A Recent CCI Meeting in Nakuru',
                'slug' => Str::slug('A Recent CCI Meeting in Nakuru'),
                'content' => 'During a recent CCI meeting, Charitable Children’s Institutions came out strongly as places of temporary shelter, care and support for children who have been harmed or…',
                'published_at' => '2024-02-12 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Safer Internet Day Celebrations',
                'slug' => Str::slug('Safer Internet Day Celebrations'),
                'content' => 'Safer Internet Day take place in February of every year to raise awareness of a safer and better internet for all, and especially for children…',
                'published_at' => '2024-02-06 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Launch of the SGBV Rescue Center',
                'slug' => Str::slug('Launch of the SGBV Rescue Center'),
                'content' => 'The launch of the SGBV Rescue Center was officiated by Dr. Harolean Norris, the CEO of HOCAN, as she handed over a copy of the…',
                'published_at' => '2022-09-29 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Sharing Gifts With Street Children',
                'slug' => Str::slug('Sharing Gifts With Street Children'),
                'content' => 'Christmas was never the same without sharing gifts with street children. A prayer, a talk, and more counselling sessions fostered that close touch that only…',
                'published_at' => '2017-12-25 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Donating Laptops for Computer Lab',
                'slug' => Str::slug('Donating Laptops for Computer Lab'),
                'content' => 'HOCAN was donating laptops for Computer Lab launch as part of our Educational Support Initiative as can be seen in this event in Nakuru County,…',
                'published_at' => '2017-11-15 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Food Donations in Nakuru Slums',
                'slug' => Str::slug('Food Donations in Nakuru Slums'),
                'content' => 'HOCAN distributed foodstuffs in the slum areas of Bondeni and Ronda of Nakuru as part of the Community Outreach & Awareness efforts. You too can…',
                'published_at' => '2017-09-30 00:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('news')->insert($newsItems);
    }
}