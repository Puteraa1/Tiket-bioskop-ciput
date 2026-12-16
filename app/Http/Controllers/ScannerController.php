<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\BlockCipherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScannerController extends Controller
{
    public function __construct(
        protected BlockCipherService $cipherService
    ) {}

    public function index(): View
    {
        return view('scanner.index');
    }

    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'qr_content' => ['required', 'string'],
        ]);

        // 1. Ekstrak token jika QR berisi URL lengkap (contoh: https://.../ticket/customer?token=...)
        $token = $this->extractToken($request->input('qr_content'));

        // 2. Proses Dekripsi AES-256-CBC di Server
        $payload = $this->cipherService->decryptData($token);

        if (!$payload) {
            return response()->json([
                'status'  => 'invalid',
                'title'   => 'TIKET PALSU / TIDAK VALID',
                'message' => 'Gagal mendekripsi token AES-256-CBC. QR Code tidak dikenali atau telah dimodifikasi.',
            ], 422);
        }

        // 3. Cari data tiket di database (utama via secure_token, fallback via payload)
        $ticket = Ticket::with(['transaction.event', 'seat', 'checkedInBy'])
            ->where('secure_token', $token)
            ->first();

        if (!$ticket && isset($payload['ticket_id'])) {
            $ticket = Ticket::with(['transaction.event', 'seat', 'checkedInBy'])
                ->find($payload['ticket_id']);
        }

        if (!$ticket && (isset($payload['txn_id']) || isset($payload['transaction_id']))) {
            $txnId = $payload['txn_id'] ?? $payload['transaction_id'];
            $seatCode = $payload['seat'] ?? $payload['seat_code'] ?? null;

            $ticket = Ticket::with(['transaction.event', 'seat', 'checkedInBy'])
                ->where('transaction_id', $txnId)
                ->when($seatCode, fn ($q) => $q->whereHas('seat', fn ($sq) => $sq->where('seat_code', $seatCode)))
                ->first();
        }

        if (!$ticket) {
            return response()->json([
                'status'  => 'invalid',
                'title'   => 'TIKET TIDAK DITEMUKAN',
                'message' => 'Token berhasil didekripsi, tetapi data tiket tidak terdaftar di database.',
                'payload' => $payload,
            ], 404);
        }

        $transaction = $ticket->transaction;
        $ticketData = [
            'booking_id'   => '#' . str_pad($transaction->id, 6, '0', STR_PAD_LEFT),
            'event_title'  => $transaction->event->title,
            'show_time'    => $transaction->event->show_time->translatedFormat('d M Y - H:i') . ' WIB',
            'guest_name'   => $transaction->guest_name,
            'guest_type'   => $transaction->guest_type->value === 'instansi'
                ? $transaction->institution_name
                : 'Umum',
            'seat_code'    => $ticket->seat->seat_code,
            'checked_in_at'=> $ticket->checked_in_at?->translatedFormat('d M Y, H:i:s') . ' WIB',
        ];

        // 4. Cek Status Pembayaran
        if ($transaction->payment_status !== 'paid') {
            return response()->json([
                'status'  => 'unpaid',
                'title'   => 'TIKET BELUM LUNAS',
                'message' => 'Transaksi ini belum menyelesaikan pembayaran.',
                'ticket'  => $ticketData,
                'payload' => $payload,
            ], 403);
        }

        // 5. Cek Status Pembatalan
        if ($ticket->cancelled_at !== null) {
            return response()->json([
                'status'  => 'cancelled',
                'title'   => 'TIKET DIBATALKAN',
                'message' => 'Tiket kursi ' . $ticket->seat->seat_code . ' telah dibatalkan pada ' . $ticket->cancelled_at->translatedFormat('d M Y H:i') . ' WIB.',
                'ticket'  => $ticketData,
                'payload' => $payload,
            ], 403);
        }

        // 6. Cek Tiket Ganda (Sudah Pernah Dipakai Masuk)
        if ($ticket->checked_in_at !== null) {
            return response()->json([
                'status'  => 'already_used',
                'title'   => 'TIKET SUDAH DIGUNAKAN',
                'message' => 'Tiket ini sudah dipindai masuk pada ' . $ticket->checked_in_at->translatedFormat('d M Y, H:i:s') . ' WIB.',
                'ticket'  => $ticketData,
                'payload' => $payload,
            ], 409);
        }

        // 7. Tandai Tiket Sudah Dipakai (Check-In Berhasil)
        $ticket->update([
            'checked_in_at' => now(),
            'checked_in_by' => Auth::id(),
        ]);

        $ticketData['checked_in_at'] = $ticket->checked_in_at->translatedFormat('d M Y, H:i:s') . ' WIB';

        return response()->json([
            'status'     => 'valid',
            'title'      => 'TIKET VALID — SILAKAN MASUK',
            'message'    => 'Verifikasi AES-256-CBC berhasil dan status tiket telah ditandai masuk.',
            'ticket'     => $ticketData,
            'payload'    => $payload,
            'ciphertext' => $token,
        ], 200);
    }

    /**
     * Ambil ciphertext dari URL QR (query ?token= atau path) maupun teks mentah
     */
    private function extractToken(string $rawContent): string
    {
        $content = trim($rawContent);

        if (filter_var($content, FILTER_VALIDATE_URL)) {
            $parsed = parse_url($content);

            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $queryParams);
                if (!empty($queryParams['token'])) {
                    // Kembalikan spasi menjadi '+' karena URL query mengubah '+' pada Base64 menjadi spasi
                    return str_replace(' ', '+', $queryParams['token']);
                }
            }

            if (!empty($parsed['path'])) {
                $segments = array_values(array_filter(explode('/', $parsed['path'])));
                $lastSegment = end($segments);
                if ($lastSegment) {
                    return str_replace(' ', '+', urldecode($lastSegment));
                }
            }
        }

        return $content;
    }
}