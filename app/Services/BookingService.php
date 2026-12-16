<?php

namespace App\Services;

use App\Repositories\SeatRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\TicketRepository;
use App\Enums\SeatStatus;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Exception;

class BookingService
{
    public function __construct(
        protected SeatRepository $seatRepository,
        protected TransactionRepository $transactionRepository,
        protected TicketRepository $ticketRepository
    ) {}

    public function handle(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $seatIds = $data['seat_ids'];

            // 1. Get seats with lock (pessimistic locking)
            $seats = $this->seatRepository->getAvailableByIdsWithLock($seatIds);

            // 2. Validate all requested seats are available
            if ($seats->count() !== count($seatIds)) {
                throw new Exception('Satu atau beberapa kursi yang dipilih sudah dipesan orang lain. Silakan pilih kursi lain.');
            }

            // 3. Create the transaction record
            $transaction = $this->transactionRepository->create([
                'event_id' => $data['event_id'],
                'guest_name' => $data['guest_name'],
                'guest_type' => $data['guest_type'],
                'institution_name' => $data['guest_type'] === 'instansi' ? ($data['institution_name'] ?? null) : null,
                'total_tickets' => count($seatIds),
                'payment_status' => 'pending',
            ]);

            // 4. Create tickets
            $this->ticketRepository->createMany($transaction, $seats);

            // 5. Update seat statuses to booked
            $this->seatRepository->updateStatus($seatIds, SeatStatus::Booked);

            // 6. Generate Midtrans Snap Token
            $this->generateMidtransSnapToken($transaction);

            return $transaction;
        });
    }

    public function generateMidtransSnapToken(Transaction $transaction): string
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],
        ];

        $transaction->loadMissing('event');
        $event = $transaction->event;
        $ticketPrice = (int) ($event ? $event->ticket_price : 0);
        $grossAmount = (int) $transaction->total_tickets * $ticketPrice;

        if ($grossAmount <= 0) {
            $grossAmount = 1000;
        }

        $params = [
            'transaction_details' => [
                'order_id'     => 'ELKA-' . $transaction->id . '-' . time(),
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $transaction->guest_name,
                'email'      => Auth::user()?->email ?? 'guest@elkapos.test',
            ],
            'item_details' => [
                [
                    'id'       => 'EVENT-' . $transaction->event_id,
                    'price'    => $ticketPrice > 0 ? $ticketPrice : 1000,
                    'quantity' => (int) $transaction->total_tickets,
                    'name'     => substr($event ? $event->title : 'Tiket Bioskop', 0, 50),
                ],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $transaction->update([
            'snap_token' => $snapToken,
        ]);

        return $snapToken;
    }
}