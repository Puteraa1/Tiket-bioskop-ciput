<?php

namespace App\Services;

use App\Repositories\TicketRepository;
use App\Repositories\SeatRepository;
use App\Enums\SeatStatus;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        protected TicketRepository $ticketRepository,
        protected SeatRepository $seatRepository
    ) {}

    public function cancel(Ticket $ticket): Ticket
    {
        return DB::transaction(function () use ($ticket) {
            // 1. Cancel the ticket (set cancelled_at = now())
            $cancelledTicket = $this->ticketRepository->cancel($ticket);

            // 2. Mark the seat back as available
            $this->seatRepository->updateStatus([$ticket->seat_id], SeatStatus::Available);

            return $cancelledTicket;
        });
    }
}
