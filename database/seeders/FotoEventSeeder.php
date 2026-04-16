<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FotoEvent;

class FotoEventSeeder extends Seeder
{
    public function run(): void
    {
        $fotoEvents = [
            // Event 1 - Acoustic Night
            [
                'event_id' => 1,
                'foto_path' => 'images/event/acoustic-night-1.jpg',
            ],
            [
                'event_id' => 1,
                'foto_path' => 'images/event/acoustic-night-2.jpg',
            ],
            [
                'event_id' => 1,
                'foto_path' => 'images/event/acoustic-night-3.jpg',
            ],

            // Event 2 - Coffee Workshop
            [
                'event_id' => 2,
                'foto_path' => 'images/event/workshop-1.jpg',
            ],
            [
                'event_id' => 2,
                'foto_path' => 'images/event/workshop-2.jpg',
            ],

            // Event 3 - Jazz Performance
            [
                'event_id' => 3,
                'foto_path' => 'images/event/jazz-1.jpg',
            ],
            [
                'event_id' => 3,
                'foto_path' => 'images/event/jazz-2.jpg',
            ],
            [
                'event_id' => 3,
                'foto_path' => 'images/event/jazz-3.jpg',
            ],

            // Event 4 - Art Exhibition
            [
                'event_id' => 4,
                'foto_path' => 'images/event/art-1.jpg',
            ],
            [
                'event_id' => 4,
                'foto_path' => 'images/event/art-2.jpg',
            ],

            // Event 5 - Open Mic
            [
                'event_id' => 5,
                'foto_path' => 'images/event/openmic-1.jpg',
            ],

            // Event 6 - Board Games
            [
                'event_id' => 6,
                'foto_path' => 'images/event/boardgame-1.jpg',
            ],
            [
                'event_id' => 6,
                'foto_path' => 'images/event/boardgame-2.jpg',
            ],
        ];

        foreach ($fotoEvents as $fotoEvent) {
            FotoEvent::create($fotoEvent);
        }
    }
}

