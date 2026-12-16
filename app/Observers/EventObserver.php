<?php

namespace App\Observers;

use App\Models\Event;
use App\Models\Seat;

class EventObserver
{
    public function created(Event $event): void
    {
        $rows = $event->seat_rows;
        $cols = $event->seat_columns;
        $seats = [];

        for ($r = 1; $r <= $rows; $r++) {
            $rowLetter = chr(64 + $r); // 65 is 'A'
            for ($c = 1; $c <= $cols; $c++) {
                $seats[] = [
                    'event_id' => $event->id,
                    'seat_code' => $rowLetter . $c,
                    'status' => 'available',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Bulk insert for optimal performance
        Seat::insert($seats);
    }
}
