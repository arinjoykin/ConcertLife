<?php

namespace Database\Seeders;

use App\Models\Concert;
use Illuminate\Database\Seeder;

class ConcertSeeder extends Seeder
{
    public function run(): void
    {
        $concerts = [
            ['title' => 'Neon Nights', 'artist' => 'The Midnight', 'concert_date' => '2026-11-15 20:00', 'venue' => 'Олимпийский, Москва', 'description' => 'Синтвейв-вечер с живым звуком.', 'price' => 4500, 'total_tickets' => 500, 'available_tickets' => 500],
            ['title' => 'Symphonic Rock', 'artist' => 'Apocalyptica', 'concert_date' => '2026-12-02 19:30', 'venue' => 'БКЗ Октябрьский, СПб', 'description' => 'Классика в металлической обработке.', 'price' => 5200, 'total_tickets' => 300, 'available_tickets' => 300],
            ['title' => 'Lo-Fi Evening', 'artist' => 'Nujabes Tribute', 'concert_date' => '2026-11-28 21:00', 'venue' => 'Клуб Космонавт, СПб', 'description' => 'Тёплый вечер под винил.', 'price' => 2200, 'total_tickets' => 150, 'available_tickets' => 150],
        ];
        
        foreach ($concerts as $c) {
            Concert::create($c);
        }
    }
}