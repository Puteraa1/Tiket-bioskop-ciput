<?php

namespace App\Repositories;

use App\Models\Seat;
use App\Enums\SeatStatus;
use Illuminate\Database\Eloquent\Collection;

class SeatRepository extends BaseRepository
{
    protected function model(): string
    {
        return Seat::class;
    }

    public function getByEvent(int $eventId): Collection
    {
        return $this->query()
            ->where('event_id', $eventId)
            ->orderBy('seat_code', 'asc')
            ->get();
    }

    public function getAvailableByIdsWithLock(array $ids): Collection
    {
        return $this->query()
            ->whereIn('id', $ids)
            ->where('status', SeatStatus::Available->value)
            ->lockForUpdate()
            ->get();
    }

    public function updateStatus(array $seatIds, SeatStatus $status): void
    {
        $this->query()
            ->whereIn('id', $seatIds)
            ->update(['status' => $status->value]);
    }
}
