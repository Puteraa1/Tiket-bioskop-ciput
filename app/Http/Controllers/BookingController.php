<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Transaction;
use App\Repositories\EventRepository;
use App\Repositories\TransactionRepository;
use App\Services\BookingService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected TransactionRepository $transactionRepository,
        protected EventRepository $eventRepository
    ) {}

    public function index(Request $request): View
    {
        $search  = $request->input('search');
        $eventId = $request->input('event_id');

        $transactions = $this->transactionRepository->paginateWithRelations(15, $search, $eventId);
        $events       = $this->eventRepository->all();
        $stats        = $this->transactionRepository->getStats();

        return view('bookings.index', compact('transactions', 'events', 'stats'));
    }

    public function store(StoreBookingRequest $request)
    {
        try {
            $transaction = $this->bookingService->handle($request->validated());

            if ($request->wantsJson()) {
                return response()->json([
                    'success'        => true,
                    'message'        => 'Pemesanan berhasil dibuat. Silakan selesaikan pembayaran di halaman invoice.',
                    'transaction_id' => $transaction->id,
                    'invoice_url'    => route('bookings.invoice', $transaction->id),
                ]);
            }

            return redirect()->route('bookings.invoice', $transaction->id)
                ->with('success', 'Pemesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
        } catch (Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function invoice(int | string $id): View
    {
        $transaction = $this->transactionRepository->findWithRelations($id);

        if (empty($transaction->snap_token) && $transaction->payment_status !== 'paid') {
            $this->bookingService->generateMidtransSnapToken($transaction);
        }

        $signedUrl = $transaction->payment_status === 'paid'
            ? URL::signedRoute('ticket.shared', ['transaction' => $transaction->id])
            : null;

        return view('bookings.invoice', compact('transaction', 'signedUrl'));
    }

    public function paymentSuccess(Transaction $transaction)
    {
        $transaction->update([
            'payment_status' => 'paid',
        ]);

        $signedUrl = URL::signedRoute('ticket.shared', ['transaction' => $transaction->id]);

        return response()->json([
            'success'    => true,
            'message'    => 'Pembayaran berhasil dikonfirmasi!',
            'ticket_url' => $signedUrl,
        ]);
    }
}
