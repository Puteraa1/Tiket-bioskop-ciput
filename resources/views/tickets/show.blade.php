<x-ticket-layout>

    <!-- Success or Notice -->
    <div class="mb-4 no-print text-center">
        <span class="px-3 py-1 bg-green-50 text-green-700 font-semibold text-xs border border-green-200 rounded-full inline-flex items-center">
            <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            Tiket Berhasil Disimpan di Riwayat
        </span>
    </div>

    <!-- Print styling specifically for ticket boarding passes -->
    <style>
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: 2px solid black !important;
                page-break-after: always;
            }
        }
    </style>

    <div class="space-y-6">
        @php
            $activeTickets = $transaction->tickets->whereNull('cancelled_at');
        @endphp

        @if($activeTickets->isEmpty())
            <div class="bg-white p-8 rounded-2xl shadow-xl text-center border border-gray-150">
                <svg class="mx-auto h-16 w-16 text-cinema-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h3 class="mt-4 text-lg font-bold text-cinema-dark">Semua Tiket Dibatalkan</h3>
                <p class="text-sm text-gray-500 mt-2">Semua pemesanan tiket dalam transaksi ini telah dibatalkan oleh resepsionis.</p>
                <div class="mt-6">
                    <a href="{{ route('ticket.mine') }}" class="inline-flex items-center px-4 py-2 bg-cinema-dark text-white rounded-md font-semibold text-xs uppercase tracking-wider hover:bg-gray-800 transition">
                        Lihat Tiket Saya
                    </a>
                </div>
            </div>
        @else
            <!-- Data untuk localStorage -->
            <div id="ticket-history-meta" class="hidden"
                data-id="{{ $transaction->id }}"
                data-title="{{ $transaction->event->title }}"
                data-date="{{ $transaction->event->show_time->translatedFormat('d M Y, H:i') }} WIB"
                data-seats="{{ $activeTickets->map(fn($t) => $t->seat->seat_code)->join(', ') }}">
            </div>

            <!-- Navigation buttons at top -->
            <div class="flex justify-between items-center no-print px-1">
                <a href="{{ route('ticket.mine') }}" class="group inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-cinema-dark transition">
                    <svg class="h-3.5 w-3.5 text-gray-400 group-hover:text-cinema-dark transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Riwayat Tiket Saya</span>
                </a>
                <button onclick="window.print()" class="inline-flex items-center px-3 py-1.5 bg-cinema-red text-white text-xs font-bold rounded-lg hover:bg-red-700 transition shadow-sm">
                    Cetak / Simpan PDF
                </button>
            </div>

            <!-- Loop each active ticket as a separate boarding pass -->
            @foreach($activeTickets as $index => $ticket)
                @php
                    $customerTicketUrl = route('ticket.customer', ['token' => $ticket->secure_token]);
                @endphp

                <div class="ticket-card bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-150 flex flex-col relative">

                    <!-- Ticket Header -->
                    <div class="bg-cinema-dark p-6 text-white text-center relative flex flex-col items-center">
                        <div class="absolute top-3 left-4 bg-cinema-red text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded tracking-widest">
                            BOARDING PASS
                        </div>
                        <img src="{{ asset('assets/image/logo.png') }}" alt="Logo Ciput" class="h-8 w-8 object-contain rounded-full border border-gray-700/50 shadow-xs mt-2">
                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">CIPUT COMMUNITY</div>
                        <h4 class="font-black text-xl tracking-tight mt-0.5 truncate">{{ $transaction->event->title }}</h4>
                    </div>

                    <!-- Ticket Main Body -->
                    <div class="p-6 space-y-6 bg-white">

                        <!-- Guest & Schedule Grid -->
                        <div class="grid grid-cols-2 gap-4 border-b border-gray-100 pb-4 text-xs">
                            <div>
                                <span class="text-gray-400 block font-bold uppercase tracking-wider text-[10px]">PENGUNJUNG</span>
                                <span class="font-extrabold text-cinema-dark text-sm truncate block mt-0.5">{{ $transaction->guest_name }}</span>
                                @if($transaction->guest_type->value === 'instansi')
                                    <span class="text-[9px] text-gray-500 block truncate mt-0.5">{{ $transaction->institution_name }}</span>
                                @endif
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block font-bold uppercase tracking-wider text-[10px]">TANGGAL / WAKTU</span>
                                <span class="font-extrabold text-cinema-dark text-sm block mt-0.5">{{ $transaction->event->show_time->translatedFormat('d M Y') }}</span>
                                <span class="text-[10px] text-cinema-red font-bold font-mono block">{{ $transaction->event->show_time->translatedFormat('H:i') }} WIB</span>
                            </div>
                        </div>

                        <!-- Ticket details with large Seat Code -->
                        <div class="flex justify-between items-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <div>
                                <span class="text-gray-400 block font-bold uppercase tracking-wider text-[9px]">NOMOR KURSI</span>
                                <span class="text-3xl font-black text-cinema-red font-mono">{{ $ticket->seat->seat_code }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block font-bold uppercase tracking-wider text-[9px]">TARIF MASUK</span>
                                <span class="text-base font-black text-cinema-dark font-mono block mt-0.5">Rp {{ number_format($transaction->event->ticket_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Dashed Tear-off line -->
                        <div class="relative py-2">
                            <div class="absolute left-0 right-0 border-t-2 border-dashed border-gray-300"></div>
                            <div class="absolute -left-9 top-[-1px] w-6 h-6 rounded-full bg-cinema-surface border-r border-gray-150"></div>
                            <div class="absolute -right-9 top-[-1px] w-6 h-6 rounded-full bg-cinema-surface border-l border-gray-150"></div>
                        </div>

                        <!-- Validation QR Code Section -->
                        <div class="flex flex-col items-center justify-center space-y-2.5 pt-2">
                            <div class="bg-white p-2.5 rounded-lg border border-gray-200 shadow-sm flex items-center justify-center">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->color(29, 41, 57)->generate($customerTicketUrl) !!}
                            </div>
                            <span class="text-[10px] text-gray-500 font-bold tracking-wide uppercase text-center">
                                Tunjukkan QR Code ini ke Petugas Pintu Masuk
                            </span>
                        </div>

                    </div>

                    <!-- Footer of Ticket -->
                    <div class="bg-gray-55 border-t border-gray-100 px-6 py-4 flex justify-between items-center text-[10px] text-gray-500 font-bold uppercase">
                        <span>#{{ $index + 1 }} dari {{ $activeTickets->count() }} TIKET</span>
                        <span>POS-ID: {{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>

                </div>
            @endforeach
        @endif

        <x-footer-credit />
    </div>

    <!-- localStorage Autosave -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const metaEl = document.getElementById('ticket-history-meta');
            if (!metaEl) return;

            try {
                let ticketHistory = localStorage.getItem('cinema_tickets_list');
                ticketHistory = ticketHistory ? JSON.parse(ticketHistory) : [];

                const newItem = {
                    id: metaEl.dataset.id,
                    url: window.location.href,
                    title: metaEl.dataset.title,
                    date: metaEl.dataset.date,
                    seats: metaEl.dataset.seats
                };

                const existingIndex = ticketHistory.findIndex(item => item.id === newItem.id);
                if (existingIndex !== -1) {
                    ticketHistory[existingIndex] = newItem;
                } else {
                    ticketHistory.unshift(newItem);
                }

                localStorage.setItem('cinema_tickets_list', JSON.stringify(ticketHistory));
            } catch (e) {
                console.error("Gagal menyimpan tiket ke localStorage:", e);
            }
        });
    </script>
</x-ticket-layout>