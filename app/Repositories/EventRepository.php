<?php

namespace App\Repositories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;

class EventRepository extends BaseRepository
{
    protected function model(): string
    {
        return Event::class;
    }

    public function allWithSeatCounts(): Collection
    {
        return $this->query()
            ->withCount([
                'seats',
                'seats as booked_seats_count' => function ($query) {
                    $query->where('status', 'booked');
                }
            ])
            ->orderBy('show_time', 'asc')
            ->get();
    }

    public function findWithSeats(int $id): Event
    {
        return $this->query()
            ->with(['seats' => function ($query) {
                $query->orderBy('seat_code', 'asc');
            }])
            ->findOrFail($id);
    }

    public function onlyTrashedWithSeatCounts(): Collection
    {
        return $this->query()
            ->onlyTrashed()
            ->withCount([
                'seats',
                'seats as booked_seats_count' => function ($query) {
                    $query->where('status', 'booked');
                }
            ])
            ->orderBy('show_time', 'asc')
            ->get();
    }

    public function findTrashedOrFail(int $id): Event
    {
        return $this->query()
            ->onlyTrashed()
            ->findOrFail($id);
    }
}
