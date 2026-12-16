<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Receptionist User
        User::updateOrCreate(
            ['email' => 'resepsionis@cinema.com'],
            [
                'name' => 'Resepsionis Cinema',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Seed Sample Events (Observer will auto-generate their seat layouts!)
        
        // Event 1: Spider-Man (Medium layout)
        Event::create([
            'title' => 'Spider-Man: No Way Home',
            'description' => 'Peter Parker meminta bantuan Doctor Strange untuk memulihkan rahasia identitasnya, namun mantra tersebut tidak sengaja membuka gerbang multiverse.',
            'show_time' => now()->addDays(2)->setHour(14)->setMinute(30)->setSecond(0),
            'ticket_price' => 35000.00,
            'seat_rows' => 8, // A to H
            'seat_columns' => 10, // 80 seats total
        ]);

        // Event 2: Interstellar (Large layout)
        Event::create([
            'title' => 'Interstellar',
            'description' => 'Sekelompok astronot menjelajahi lubang cacing untuk mencari planet baru yang layak huni bagi umat manusia di masa depan.',
            'show_time' => now()->addDays(4)->setHour(19)->setMinute(00)->setSecond(0),
            'ticket_price' => 45000.00,
            'seat_rows' => 12, // A to L
            'seat_columns' => 12, // 144 seats total
        ]);

        // Event 3: Stand by Me Doraemon (Small layout)
        Event::create([
            'title' => 'Stand by Me Doraemon',
            'description' => 'Kisah persahabatan awal hingga akhir perjalanan mengharukan antara Nobita dan robot kucing masa depan, Doraemon.',
            'show_time' => now()->addDays(7)->setHour(11)->setMinute(15)->setSecond(0),
            'ticket_price' => 25000.00,
            'seat_rows' => 5, // A to E
            'seat_columns' => 6, // 30 seats total
        ]);
    }
}
