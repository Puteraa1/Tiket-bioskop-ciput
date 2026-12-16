<x-ticket-layout>
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-150 p-8 min-h-[400px] flex flex-col">

        <!-- Header -->
        <div class="border-b border-gray-100 pb-4 mb-6 flex flex-col items-center">
            <img src="{{ asset('assets/image/logo.png') }}" alt="Logo Ciput" class="h-12 w-12 object-contain rounded-full border border-gray-200 shadow-sm mb-3">
            <h3 class="font-black text-xl text-cinema-dark text-center">Daftar Tiket Saya</h3>
            <p class="text-xs text-gray-500 text-center mt-1">Riwayat pemesanan tiket bioskop Anda yang tersimpan di
                perangkat ini.</p>
        </div>

        <!-- Dynamic List Container (Rendered by JS) -->
        <div id="tickets-history-container" class="grow space-y-4">
            <!-- Loading Indicator -->
            <div class="text-center py-12 text-gray-400 text-sm font-semibold">
                Memuat riwayat tiket...
            </div>
        </div>

    </div>

    <!-- Footer link back -->
    <x-footer-credit />

    <!-- JavaScript to parse and render localStorage history -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('tickets-history-container');

            try {
                const historyData = localStorage.getItem('cinema_tickets_list');
                const history = historyData ? JSON.parse(historyData) : [];

                // Clear container
                container.innerHTML = '';

                if (history.length === 0) {
                    // Empty state layout
                    container.innerHTML = `
                        <div class="text-center py-10">
                            <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                            <h4 class="mt-4 font-extrabold text-cinema-dark text-base">Belum Ada Tiket</h4>
                            <p class="text-xs text-gray-500 mt-2 px-4 leading-relaxed">
                                Tiket Anda akan otomatis muncul di sini setelah Anda memindai QR Code boarding pass yang diberikan oleh resepsionis.
                            </p>
                        </div>
                    `;
                    return;
                }

                // Render list of tickets
                history.forEach(item => {
                    const ticketElement = document.createElement('div');
                    ticketElement.className =
                        'p-4 bg-gray-50 hover:bg-red-50/30 rounded-2xl border border-gray-150 hover:border-cinema-red/30 transition-all duration-200 flex justify-between items-center group';

                    ticketElement.innerHTML = `
                        <div class="space-y-1 w-3/4">
                            <h4 class="font-extrabold text-sm text-cinema-dark group-hover:text-cinema-red transition-colors truncate">${item.title}</h4>
                            <p class="text-[10px] text-gray-500 font-bold font-mono">${item.date}</p>
                            <div class="flex items-center space-x-1 pt-1">
                                <span class="text-[9px] bg-red-100 text-cinema-red px-1.5 py-0.5 rounded font-extrabold font-mono tracking-wider">KURSI</span>
                                <span class="text-xs font-bold text-cinema-dark font-mono truncate">${item.seats}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <a href="${item.url}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-cinema-dark text-white hover:bg-cinema-red transition-all duration-200 shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    `;
                    container.appendChild(ticketElement);
                });

            } catch (e) {
                console.error("Gagal memuat riwayat tiket:", e);
                container.innerHTML = `
                    <div class="text-center py-10 text-cinema-red text-xs font-bold">
                        Gagal memuat data riwayat tiket dari perangkat Anda.
                    </div>
                `;
            }
        });
    </script>
    </x-layouts.ticket>
