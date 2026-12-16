<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center no-print">
            <h2 class="font-semibold text-xl text-cinema-dark leading-tight">
                {{ __('Invoice Pemesanan') }}
            </h2>
            <div class="flex space-x-3">
                <button onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 bg-cinema-dark border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition shadow-sm">
                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Resi / PDF
                </button>
                <a href="{{ route('events.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
            .print-receipt {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            nav, header, footer {
                display: none !important;
            }
            .min-h-screen {
                min-height: auto !important;
                background: white !important;
            }
            main {
                padding: 0 !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
        }
    </style>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-xs flex items-center no-print">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-cinema-red rounded-r-lg shadow-xs flex items-center no-print">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Main Invoice Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-150 p-8 print-receipt">

                <!-- Receipt Header -->
                <div
                    class="border-b-2 border-dashed border-gray-200 pb-6 mb-6 flex flex-col md:flex-row justify-between items-center md:items-start gap-6">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-2.5">
                            <img src="{{ asset('assets/image/logo.png') }}" alt="Logo Ciput" class="h-8 w-8 object-contain rounded-full border border-gray-200 shadow-2xs">
                            <span class="text-cinema-red font-black text-2xl tracking-tighter">Ciput POS</span>
                            <span
                                class="px-2 py-0.5 bg-gray-100 text-cinema-dark rounded text-[10px] font-bold border border-gray-200">INVOICE</span>

                            <!-- Status Pembayaran Badge -->
                            @if ($transaction->payment_status === 'paid')
                                <span class="px-2.5 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-extrabold border border-green-300 uppercase">
                                    LUNAS (PAID)
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-extrabold border border-amber-300 uppercase">
                                    MENUNGGU PEMBAYARAN
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-1">ID Transaksi:
                            #TXN-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-gray-500">Tanggal:
                            {{ $transaction->created_at->translatedFormat('d F Y H:i') }} WIB</p>
                    </div>

                    <!-- QR Code muncul HANYA jika sudah PAID -->
                    @if ($transaction->payment_status === 'paid' && $signedUrl)
                        <div
                            class="text-center bg-gray-50 p-4 rounded-xl border border-gray-150 flex flex-col items-center">
                            <div id="qrcode-container"
                                class="bg-white p-2 rounded border border-gray-200 shadow-sm flex items-center justify-center">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->color(29, 41, 57)->generate($signedUrl) !!}
                            </div>
                            <span class="text-[10px] text-gray-500 font-bold mt-2 tracking-wide uppercase">Scan QR Tiket
                                Tamu</span>
                            <div class="mt-2 flex items-center space-x-1 no-print">
                                <input type="text" readonly id="guest-url-field" value="{{ $signedUrl }}"
                                    class="text-[10px] font-mono p-1 border border-gray-200 rounded w-28 bg-white text-gray-500 focus:outline-none focus:ring-0">
                                <button onclick="copyGuestUrl()"
                                    class="px-1.5 py-1 bg-cinema-dark text-white rounded text-[10px] hover:bg-gray-800 transition">Copy</button>
                            </div>
                            <a href="{{ $signedUrl }}"
                                class="mt-2 w-full inline-flex justify-center items-center px-3 py-1.5 bg-green-600 text-white rounded text-[10px] font-bold uppercase tracking-wider hover:bg-green-700 transition no-print">
                                Buka Halaman Tiket QR
                            </a>
                        </div>
                    @else
                        <div
                            class="text-center bg-amber-50/70 p-4 rounded-xl border border-amber-200 flex flex-col items-center justify-center max-w-[200px]">
                            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mb-2">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <span class="text-[10px] text-amber-900 font-extrabold tracking-wide uppercase">QR Tiket Terkunci</span>
                            <p class="text-[10px] text-amber-700 mt-1 leading-tight">
                                Selesaikan pembayaran terlebih dahulu untuk membuka QR Code tiket.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Transaction Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-3">Informasi Film</h4>
                        <div class="space-y-2 text-sm text-cinema-dark">
                            <div>Film: <span
                                    class="font-bold text-base text-cinema-dark block mt-0.5">{{ $transaction->event->title }}</span>
                            </div>
                            <div>Jadwal Tayang: <span
                                    class="font-semibold">{{ $transaction->event->show_time->translatedFormat('d F Y - H:i') }}
                                    WIB</span></div>
                            <div>Harga Tiket: <span class="font-semibold font-mono">Rp
                                    {{ number_format($transaction->event->ticket_price, 0, ',', '.') }}</span></div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-3">Detail Pengunjung</h4>
                        <div class="space-y-2 text-sm text-cinema-dark">
                            <div>Nama Tamu: <span
                                    class="font-bold block mt-0.5 text-base">{{ $transaction->guest_name }}</span>
                            </div>
                            <div>Tipe: <span
                                    class="font-semibold px-2 py-0.5 text-xs bg-gray-100 border border-gray-200 rounded-full capitalize">{{ $transaction->guest_type->value }}</span>
                            </div>
                            @if ($transaction->guest_type->value === 'instansi')
                                <div>Instansi: <span
                                        class="font-bold block mt-0.5">{{ $transaction->institution_name }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Invoiced Seats/Tickets List -->
                <div class="border-t border-gray-150 pt-6">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-4">Daftar Kursi & Tiket</h4>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 text-cinema-dark text-xs uppercase tracking-wider font-semibold">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left">Kode Kursi</th>
                                    <th scope="col" class="px-4 py-3 text-left">ID Tiket (UUID)</th>
                                    <th scope="col" class="px-4 py-3 text-center">Status</th>
                                    <th scope="col" class="px-4 py-3 text-center no-print">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-150 text-sm">
                                @foreach ($transaction->tickets as $ticket)
                                    @php
                                        $isCancelled = $ticket->cancelled_at !== null;
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td
                                            class="px-4 py-3 whitespace-nowrap font-mono font-bold text-cinema-dark text-base">
                                            Kursi {{ $ticket->seat->seat_code }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap font-mono text-xs text-gray-500">
                                            {{ $ticket->id }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            @if ($isCancelled)
                                                <span
                                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-cinema-red border border-red-200">
                                                    Dibatalkan
                                                </span>
                                            @elseif ($transaction->payment_status !== 'paid')
                                                <span
                                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                    Menunggu Bayar
                                                </span>
                                            @else
                                                <span
                                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                    Aktif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center no-print">
                                            @if (!$isCancelled)
                                                <form action="{{ route('tickets.cancel', $ticket->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tiket untuk kursi {{ $ticket->seat->seat_code }}? Kursi akan dikosongkan kembali untuk dipesan.')"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="text-xs text-cinema-red hover:underline font-semibold bg-red-50 hover:bg-red-100 border border-red-200 px-2 py-1 rounded">
                                                        Batalkan Tiket
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Total Amount Summary & Payment Action Block -->
                <div class="border-t border-gray-150 mt-6 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="no-print">
                        @if ($transaction->payment_status !== 'paid' && $transaction->snap_token)
                            <button id="pay-button" type="button"
                                data-snap-token="{{ $transaction->snap_token }}"
                                data-success-url="{{ route('bookings.pay-success', $transaction->id) }}"
                                data-csrf="{{ csrf_token() }}"
                                class="inline-flex items-center px-6 py-3 bg-cinema-red border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-wider hover:bg-red-700 transition shadow-md cursor-pointer">
                                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Bayar Sekarang
                            </button>
                        @elseif ($transaction->payment_status === 'paid')
                            <div class="inline-flex items-center px-4 py-2 bg-green-50 border border-green-200 text-green-700 rounded-lg text-xs font-bold">
                                ✓ Pembayaran Lunas via Midtrans
                            </div>
                        @endif
                    </div>

                    <div class="text-right space-y-1.5 w-64">
                        <div class="flex justify-between text-sm text-gray-500 font-semibold">
                            <span>Harga Satuan:</span>
                            <span class="font-mono">Rp
                                {{ number_format($transaction->event->ticket_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500 font-semibold">
                            <span>Jumlah Tiket Aktif:</span>
                            <span>{{ $transaction->tickets->whereNull('cancelled_at')->count() }} Tiket</span>
                        </div>
                        <div
                            class="flex justify-between text-base text-cinema-dark font-bold border-t border-dashed border-gray-200 pt-2">
                            <span>Total Bayar:</span>
                            @php
                                $activeTicketsCount = $transaction->tickets->whereNull('cancelled_at')->count();
                                $totalPaid = $activeTicketsCount * $transaction->event->ticket_price;
                            @endphp
                            <span class="font-mono text-xl text-cinema-red font-black">Rp
                                {{ number_format($totalPaid, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <x-footer-credit />

    <!-- Midtrans Snap Sandbox Script -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        function copyGuestUrl() {
            const copyText = document.getElementById("guest-url-field");
            if (!copyText) return;
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            alert("Link tiket tamu berhasil disalin!");
        }

        const payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.addEventListener('click', function () {
                const snapToken = this.dataset.snapToken;
                const successUrl = this.dataset.successUrl;
                const csrfToken = this.dataset.csrf;

                window.snap.pay(snapToken, {
                    onSuccess: function (result) {
                        fetch(successUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.ticket_url) {
                                window.location.href = data.ticket_url;
                            } else {
                                window.location.reload();
                            }
                        })
                        .catch(() => {
                            window.location.reload();
                        });
                    },
                    onPending: function (result) {
                        alert('Menunggu penyelesaian pembayaran Anda.');
                    },
                    onError: function (result) {
                        alert('Terjadi kesalahan saat proses pembayaran.');
                    }
                });
            });
        }
    </script>
</x-app-layout>