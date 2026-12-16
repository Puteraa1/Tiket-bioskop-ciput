<?php

namespace App\Http\Controllers;

use App\Repositories\TicketRepository;
use App\Repositories\TransactionRepository;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Exception;

class TicketController extends Controller
{
    public function __construct(
        protected TicketRepository $ticketRepository,
        protected TransactionRepository $transactionRepository,
        protected TicketService $ticketService
    ) {}

    public function show(int|string $id): View|RedirectResponse
    {
        $transaction = $this->transactionRepository->findWithRelations($id);

        // Blokir tampilan QR Code jika transaksi belum lunas (paid)
        if ($transaction->payment_status !== 'paid') {
            if (Auth::check()) {
                return redirect()->route('bookings.invoice', $transaction->id)
                    ->with('error', 'Tiket belum lunas. Silakan selesaikan pembayaran pada invoice terlebih dahulu.');
            }

            abort(403, 'Tiket belum dibayar. Silakan selesaikan pembayaran terlebih dahulu.');
        }

        return view('tickets.show', compact('transaction'));
    }

    public function cancel(string $ticketId): RedirectResponse
    {
        try {
            $ticket = $this->ticketRepository->findOrFail($ticketId);
            
            // Check if ticket is already cancelled
            if ($ticket->cancelled_at !== null) {
                throw new Exception('Tiket ini sudah dibatalkan sebelumnya.');
            }

            $this->ticketService->cancel($ticket);
            
            return redirect()->back()->with('success', 'Tiket kursi ' . $ticket->seat->seat_code . ' berhasil dibatalkan.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function myTickets(): View
    {
        return view('tickets.my-tickets');
    }
}