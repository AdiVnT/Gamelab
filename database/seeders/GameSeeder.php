<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['name' => 'Genshin Impact', 'slug' => 'genshin-impact'],
            ['name' => 'PUBG Mobile', 'slug' => 'pubg-mobile'],
            ['name' => 'Mobile Legends', 'slug' => 'mobile-legends'],
            ['name' => 'Clash of Clans', 'slug' => 'clash-of-clans'],
            ['name' => 'Valorant', 'slug' => 'valorant'],
            ['name' => 'Minecraft', 'slug' => 'minecraft'],
            ['name' => 'Dota 2', 'slug' => 'dota-2'],
            ['name' => 'Free Fire', 'slug' => 'free-fire'],
            ['name' => 'Apex Legends', 'slug' => 'apex-legends'],
            ['name' => 'Counter-Strike 2', 'slug' => 'counter-strike-2'],
        ];

        foreach ($games as $game) {
            DB::table('games')->updateOrInsert(
                ['slug' => $game['slug']],
                [
                    'name' => $game['name'],
                    'updated_at' => now(),
                ]
            );
        }
    }
}
