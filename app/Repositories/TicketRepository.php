<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\Transaction;
use App\Services\BlockCipherService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class TicketRepository extends BaseRepository
{
    protected function model(): string
    {
        return Ticket::class;
    }

    public function createMany(Transaction $transaction, EloquentCollection $seats): Collection
    {
        $tickets = collect();
        $cipherService = new BlockCipherService();

        foreach ($seats as $seat) {
            // Data asli (Plaintext) yang akan diamankan dengan AES-256-CBC
            $payload = [
                'txn_id'   => $transaction->id,
                'event_id' => $transaction->event_id,
                'seat'     => $seat->seat_code,
                'guest'    => $transaction->guest_name,
            ];

            // Enkripsi payload menjadi Ciphertext Base64 (IV 16-byte + Blok Terenkripsi)
            $encryptedToken = $cipherService->encryptData($payload);

            $ticket = $this->create([
                'transaction_id' => $transaction->id,
                'seat_id'        => $seat->id,
                'secure_token'   => $encryptedToken,
            ]);

            $tickets->push($ticket);
        }

        return $tickets;
    }

    public function cancel(Ticket $ticket): Ticket
    {
        $ticket->update(['cancelled_at' => now()]);
        return $ticket;
    }
}