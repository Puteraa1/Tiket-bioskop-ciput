<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository extends BaseRepository
{
    protected function model(): string
    {
        return Transaction::class;
    }

    public function findWithRelations(int|string $id): Transaction
    {
        return $this->query()
            ->with(['event', 'tickets.seat'])
            ->findOrFail($id);
    }

    public function paginateWithRelations(int $perPage = 15, ?string $search = null, ?int $eventId = null): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->query()
            ->with(['event', 'tickets.seat'])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', '%' . $search . '%')
                  ->orWhere('institution_name', 'like', '%' . $search . '%')
                  ->orWhere('id', 'like', '%' . $search . '%');
            });
        }

        if ($eventId) {
            $query->where('event_id', $eventId);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getStats(): array
    {
        $transactions = $this->query()->with(['tickets', 'event'])->get();

        $totalTransactions = $transactions->count();
        $totalTickets = 0;
        $cancelledTickets = 0;
        $totalRevenue = 0;

        foreach ($transactions as $transaction) {
            foreach ($transaction->tickets as $ticket) {
                if ($ticket->cancelled_at === null) {
                    $totalTickets++;
                    $totalRevenue += $transaction->event->ticket_price;
                } else {
                    $cancelledTickets++;
                }
            }
        }

        return [
            'total_transactions' => $totalTransactions,
            'total_tickets' => $totalTickets,
            'cancelled_tickets' => $cancelledTickets,
            'total_revenue' => $totalRevenue,
        ];
    }
}



