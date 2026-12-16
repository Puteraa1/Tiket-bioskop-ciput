<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\BlockCipherService;
use Illuminate\Http\Request;

class CustomerTicketController extends Controller
{
    public function show(Request $request, BlockCipherService $cipher)
    {
        $token = $request->query('token');

        if (!$token) {
            abort(404, 'Token tiket tidak ditemukan.');
        }

        // Dekripsi ciphertext AES-256-CBC (langsung mengembalikan array atau null)
        $payload = $cipher->decryptData($token);

        if (!$payload || !isset($payload['txn_id'])) {
            abort(403, 'Gagal verifikasi kriptografi: Token tiket tidak valid atau telah dimodifikasi.');
        }

        $transaction = Transaction::with(['event', 'tickets.seat'])->findOrFail($payload['txn_id']);

        if ($transaction->payment_status !== 'paid') {
            abort(403, 'Tiket belum lunas.');
        }

        // Ambil tiket spesifik sesuai nomor kursi di dalam payload QR
        $ticket = $transaction->tickets->first(function ($t) use ($payload) {
            return isset($payload['seat']) && $t->seat && $t->seat->seat_code === $payload['seat'];
        }) ?? $transaction->tickets->first();

        if (!$ticket) {
            abort(404, 'Data tiket tidak ditemukan.');
        }

        return view('tickets.customer', [
            'ticket'      => $ticket,
            'transaction' => $transaction,
        ]);
    }
}