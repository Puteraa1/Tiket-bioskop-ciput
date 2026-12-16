<x-app-layout>
    <div class="py-6 pb-32">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex flex-col mb-6">
                <div class="mb-4">
                    <a href="{{ route('events.index') }}"
                        class="group inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 rounded-xl font-display font-bold text-xs text-slate-500 hover:text-cinema-dark hover:bg-slate-50 hover:border-slate-300 transition duration-200 shadow-sm/35">
                        <svg class="h-3.5 w-3.5 text-gray-400 group-hover:text-cinema-dark transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Kembali</span>
                    </a>
                </div>

                <h1 class="font-display font-black text-2xl sm:text-3xl text-cinema-dark tracking-tight">
                    {{ $event->title }}</h1>
                <div class="flex flex-wrap items-center gap-3 mt-3 text-sm text-gray-500 font-semibold">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-cinema-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        {{ $event->show_time->translatedFormat('d M Y - H:i') }} WIB
                    </span>
                    <span class="text-gray-300">|</span>
                    <span
                        class="flex items-center font-mono text-cinema-dark font-extrabold text-base border border-gray-200 px-2.5 py-0.5 rounded-lg bg-white shadow-sm">
                        Rp {{ number_format($event->ticket_price, 0, ',', '.') }}
                    </span>
                </div>
                @if ($event->description)
                    <p class="text-xs sm:text-sm text-gray-500 mt-3 line-clamp-2 max-w-3xl">{{ $event->description }}
                    </p>
                @endif
            </div>

            @if (session('error'))
                <div
                    class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-cinema-red rounded-r-lg text-sm flex items-center shadow-xs">
                    <svg class="h-5 w-5 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Seat Selection Map (Full Width) -->
            <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-xs border border-gray-150 flex flex-col">
                <div
                    class="mb-8 border-b border-gray-100 pb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="font-bold text-lg text-cinema-dark">Pilih Kursi Bioskop</h3>
                        <p class="text-xs text-gray-500 mt-1">Klik pada kursi kosong untuk memilih. Maksimal 5 kursi per
                            transaksi.</p>
                    </div>

                    <!-- Legend -->
                    <div
                        class="flex flex-wrap items-center gap-4 text-xs font-semibold bg-slate-50 p-3 rounded-xl border border-gray-100">
                        <div class="flex items-center space-x-1.5">
                            <div class="w-4 h-4 bg-white border border-gray-300 rounded-sm"></div>
                            <span class="text-gray-600">Kosong</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <div class="w-4 h-4 bg-cinema-red rounded-sm shadow-[0_0_8px_rgba(225,29,72,0.3)]"></div>
                            <span class="text-cinema-dark">Dipilih</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <div class="w-4 h-4 bg-gray-200 border border-gray-200 rounded-sm"></div>
                            <span class="text-gray-400">Terisi</span>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <div
                                class="w-4 h-4 bg-slate-100 border border-dashed border-gray-300 rounded-sm flex items-center justify-center text-[7px] text-slate-400 font-bold select-none">
                                G</div>
                            <span class="text-gray-500">Gang</span>
                        </div>
                    </div>
                </div>

                <!-- Screen Indicator -->
                <div class="w-full text-center mb-12">
                    <div
                        class="w-10/12 sm:w-3/5 mx-auto bg-gradient-to-b from-gray-200 to-gray-50 text-gray-500 text-xs font-bold py-2 rounded-b-[2rem] shadow-[0_4px_15px_rgba(0,0,0,0.03)] tracking-[0.2em] uppercase relative overflow-hidden border border-t-0 border-gray-200">
                        Layar Bioskop (Depan)
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent">
                        </div>
                    </div>
                </div>

                <!-- Scrollable Grid Container -->
                <div class="overflow-x-auto pb-6 flex justify-center">
                    @php
                        $aisleColumns = $event->aisle_columns;
                        $aisleRows = $event->aisle_rows;
                        $cols = $event->seat_columns;

                        // Build grid-template-columns string
                        $segments = [];
                        $prev = 0;
                        sort($aisleColumns);
                        foreach ($aisleColumns as $aisleAfter) {
                            $count = $aisleAfter - $prev;
                            if ($count > 0) {
                                $segments[] = "repeat({$count}, minmax(2.5rem, 1fr))";
                            }
                            $segments[] = '2rem'; // vertical aisle width
                            $prev = $aisleAfter;
                        }
                        $remaining = $cols - $prev;
                        if ($remaining > 0) {
                            $segments[] = "repeat({$remaining}, minmax(2.5rem, 1fr))";
                        }
                        $gridTemplateColumns = implode(' ', $segments);

                        // Group and sort seats by row
                        $seatsByRow = $event->seats->sortBy('seat_code')->groupBy(function ($seat) {
                            return preg_replace('/[0-9]/', '', $seat->seat_code);
                        });
                    @endphp

                    <!-- Dynamic CSS Grid based on column count and aisles -->
                    <div class="inline-grid gap-2.5 select-none font-sans"
                        style="grid-template-columns: {{ $gridTemplateColumns }};">
                        @foreach ($seatsByRow as $rowLetter => $rowSeats)
                            @php
                                $rowIndex = $loop->iteration;
                            @endphp

                            {{-- Horizontal Aisle spacer --}}
                            @if ($rowIndex > 1 && in_array($rowIndex - 1, $aisleRows))
                                <div
                                    class="col-span-full h-10 flex items-center justify-center bg-slate-50 border-y border-dashed border-gray-200 rounded-2xl my-2 pointer-events-none select-none text-[10px] font-bold text-slate-400 tracking-widest uppercase">
                                    GANG UTAMA BARIS KORIDOR
                                </div>
                            @endif

                            @php
                                $sortedSeats = $rowSeats->sortBy(function ($seat) {
                                    return (int) preg_replace('/[^0-9]/', '', $seat->seat_code);
                                });
                                $colIndex = 0;
                            @endphp

                            @foreach ($sortedSeats as $seat)
                                @php
                                    $colIndex++;
                                    $isBooked = $seat->status->value === 'booked';
                                @endphp

                                {{-- Vertical Aisle spacer --}}
                                @if ($colIndex > 1 && in_array($colIndex - 1, $aisleColumns))
                                    <div class="w-full flex items-center justify-center py-1 bg-slate-50 border-x border-dashed border-gray-200 text-[8px] font-bold text-slate-400 select-none rounded-lg pointer-events-none"
                                        style="writing-mode: vertical-rl; text-orientation: mixed;">
                                        GANG
                                    </div>
                                @endif

                                <div data-seat-id="{{ $seat->id }}" data-seat-code="{{ $seat->seat_code }}"
                                    class="seat-element w-10 h-10 flex items-center justify-center rounded-lg text-xs font-mono font-bold border transition-all duration-200
                                    @if ($isBooked) bg-gray-200 border-gray-200 text-gray-400 cursor-not-allowed pointer-events-none
                                    @else
                                        bg-white border-gray-300 text-cinema-dark cursor-pointer hover:bg-red-50 hover:border-cinema-red/50 hover:text-cinema-red hover:shadow-sm @endif"
                                    title="Kursi {{ $seat->seat_code }} ({{ $seat->status->value }})">
                                    {{ $seat->seat_code }}
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Bar (Transaction Summary) -->
    <div
        class="fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-[0_-10px_30px_rgba(0,0,0,0.05)] z-40 transition-transform transform translate-y-0">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-5 flex flex-col sm:flex-row items-center justify-between gap-4">

            <!-- Details Left -->
            <div class="flex items-center gap-6 sm:gap-10 w-full sm:w-auto">
                <div class="flex-1 sm:flex-none">
                    <span
                        class="block text-[10px] sm:text-xs uppercase font-extrabold text-gray-400 tracking-wider mb-0.5">Kursi
                        Dipilih</span>
                    <span id="selected-seats-label"
                        class="block font-bold text-cinema-red text-sm sm:text-base truncate max-w-[150px] sm:max-w-xs">Belum
                        ada</span>
                </div>
                <div class="h-8 border-r border-gray-200 hidden sm:block"></div>
                <div class="flex-1 sm:flex-none">
                    <span
                        class="block text-[10px] sm:text-xs uppercase font-extrabold text-gray-400 tracking-wider mb-0.5">Total
                        Tagihan</span>
                    <span id="total-price-label"
                        class="block font-black font-mono text-cinema-dark text-lg sm:text-2xl leading-none">Rp 0</span>
                </div>
            </div>

            <!-- Action Right -->
            <div class="flex items-center gap-4 w-full sm:w-auto">
                <span id="ticket-count-label"
                    class="hidden sm:inline-flex items-center justify-center text-xs font-bold text-gray-500 bg-gray-50 px-3.5 py-2 rounded-xl border border-gray-200 whitespace-nowrap">
                    0 / 5 Tiket
                </span>

                <button type="button" id="checkout-btn" disabled
                    class="w-full sm:w-auto px-8 py-3.5 sm:py-4 bg-gray-300 text-gray-500 font-extrabold rounded-2xl cursor-not-allowed hover:shadow-md transition-all duration-300 uppercase tracking-widest text-xs flex-1 flex justify-center items-center gap-2">
                    Lanjutkan
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <x-footer-credit />

    <!-- Booking Input Dialog/Modal (Native HTML5 Dialog) -->
    <dialog id="booking-dialog"
        class="backdrop:bg-black/60 bg-white rounded-3xl shadow-2xl border border-gray-150 p-8 w-[calc(100%-2rem)] max-w-md focus:outline-none transition-all duration-300 fixed inset-0 m-auto">

        <!-- Form Area Container -->
        <div id="booking-form-area">
            <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
                <h3 class="font-black text-lg text-cinema-dark flex items-center gap-2">
                    Formulir Pemesanan
                </h3>
                <button type="button" id="close-dialog-btn"
                    class="text-gray-400 hover:text-cinema-red text-2xl font-bold focus:outline-none transition-colors">&times;</button>
            </div>

            <form id="booking-form" method="POST" action="{{ route('bookings.store') }}" class="space-y-4">
                @csrf

                <!-- Hidden Fields for transaction details -->
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <div id="hidden-seats-container"></div>

                <!-- Live Error Notification for Form -->
                <div id="form-error-alert"
                    class="hidden p-4 bg-red-50 border-l-4 border-red-500 text-cinema-red rounded-r-lg text-xs flex items-start gap-2 shadow-xs">
                    <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span id="form-error-message"></span>
                </div>

                <div class="space-y-1">
                    <x-input-label for="guest_name" value="Nama Pengunjung" />
                    <x-text-input id="guest_name" class="block mt-1 w-full" type="text" name="guest_name"
                        required placeholder="Nama lengkap pengunjung..." />
                </div>

                <div class="space-y-1">
                    <x-input-label value="Tipe Pengunjung" class="mb-2" />
                    <div class="flex space-x-6 bg-cinema-surface p-3 rounded-2xl border border-gray-150">
                        <label
                            class="flex items-center text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-cinema-dark cursor-pointer group transition-colors">
                            <input type="radio" name="guest_type" value="umum" checked
                                class="w-4 h-4 mr-2 text-cinema-red focus:ring-cinema-red focus:ring-offset-0 border-gray-300 cursor-pointer"
                                id="type-umum">
                            <span>Umum</span>
                        </label>
                        <label
                            class="flex items-center text-xs font-bold uppercase tracking-wider text-gray-500 hover:text-cinema-dark cursor-pointer group transition-colors">
                            <input type="radio" name="guest_type" value="instansi"
                                class="w-4 h-4 mr-2 text-cinema-red focus:ring-cinema-red focus:ring-offset-0 border-gray-300 cursor-pointer"
                                id="type-instansi">
                            <span>Instansi</span>
                        </label>
                    </div>
                </div>

                <div id="institution-wrapper" class="hidden space-y-1">
                    <x-input-label for="institution_name" value="Nama Instansi" />
                    <x-text-input id="institution_name" class="block mt-1 w-full" type="text"
                        name="institution_name" placeholder="Nama organisasi / instansi..." />
                </div>

                <div
                    class="bg-red-50 text-cinema-red p-4 rounded-2xl border border-red-100 text-xs space-y-2 shadow-xs">
                    <div class="font-bold text-[10px] uppercase tracking-wider text-cinema-red/80">Ringkasan Akhir:
                    </div>
                    <div class="flex justify-between font-semibold">
                        <span>Kursi Dipilih:</span>
                        <span id="modal-seats-summary" class="font-extrabold font-mono text-sm">-</span>
                    </div>
                    <div class="flex justify-between font-semibold items-baseline">
                        <span>Total Pembayaran:</span>
                        <span id="modal-price-summary" class="font-black font-mono text-base text-cinema-red">-</span>
                    </div>
                </div>

                <div class="flex items-center justify-end border-t border-gray-100 pt-4 mt-6">
                    <button type="button" id="cancel-dialog-btn"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-xl font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 mr-3 transition-colors">
                        Kembali
                    </button>
                    <button type="submit" id="submit-booking-btn"
                        class="px-5 py-2 bg-cinema-red border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition duration-150 shadow-sm flex items-center gap-2">
                        <span id="submit-spinner"
                            class="hidden animate-spin rounded-full h-3.5 w-3.5 border-2 border-white border-t-transparent"></span>
                        <span id="submit-btn-text">Konfirmasi</span>
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Alert Dialog -->
    <dialog id="warning-dialog"
        class="backdrop:bg-black/60 bg-white rounded-3xl shadow-2xl border border-gray-150 p-6 sm:p-8 w-[calc(100%-2rem)] max-w-sm focus:outline-none transition-all duration-300 fixed inset-0 m-auto">
        <div class="text-center space-y-4">
            <div
                class="mx-auto w-12 h-12 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center border border-amber-200 shadow-xs">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <h3 class="font-black text-lg text-cinema-dark font-display">Batas Pemilihan Kursi</h3>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">Batas maksimal pembelian dalam 1 transaksi
                    adalah 5 tiket.</p>
            </div>
            <div class="pt-2">
                <button type="button" id="warning-close-btn"
                    class="w-full py-3 bg-cinema-dark hover:bg-gray-800 text-white font-extrabold rounded-2xl transition-all duration-200 uppercase tracking-widest text-xs shadow-sm cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </dialog>

    <!-- Metadata harga tiket untuk JS (bebas garis merah VS Code) -->
    <div id="event-pricing-meta" class="hidden" data-price="{{ $event->ticket_price }}"></div>

    <!-- JavaScript logic for seat grid reactivity and AJAX Form Submission -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pricingMeta = document.getElementById('event-pricing-meta');
            const ticketPrice = pricingMeta ? Number(pricingMeta.dataset.price) : 0;
            const selectedSeats = new Set();

            const seatElements = document.querySelectorAll('.seat-element');
            const selectedSeatsLabel = document.getElementById('selected-seats-label');
            const ticketCountLabel = document.getElementById('ticket-count-label');
            const totalPriceLabel = document.getElementById('total-price-label');
            const checkoutBtn = document.getElementById('checkout-btn');

            const bookingDialog = document.getElementById('booking-dialog');
            const closeDialogBtn = document.getElementById('close-dialog-btn');
            const cancelDialogBtn = document.getElementById('cancel-dialog-btn');
            const hiddenSeatsContainer = document.getElementById('hidden-seats-container');

            const warningDialog = document.getElementById('warning-dialog');
            const warningCloseBtn = document.getElementById('warning-close-btn');

            const bookingForm = document.getElementById('booking-form');
            const typeUmum = document.getElementById('type-umum');
            const typeInstansi = document.getElementById('type-instansi');
            const institutionWrapper = document.getElementById('institution-wrapper');
            const institutionInput = document.getElementById('institution_name');

            const modalSeatsSummary = document.getElementById('modal-seats-summary');
            const modalPriceSummary = document.getElementById('modal-price-summary');

            const submitBookingBtn = document.getElementById('submit-booking-btn');
            const submitSpinner = document.getElementById('submit-spinner');
            const submitBtnText = document.getElementById('submit-btn-text');
            const formErrorAlert = document.getElementById('form-error-alert');
            const formErrorMessage = document.getElementById('form-error-message');

            function formatRupiah(number) {
                return 'Rp ' + number.toLocaleString('id-ID');
            }

            function updateSummary() {
                const count = selectedSeats.size;
                ticketCountLabel.textContent = `${count} / 5 Tiket`;

                if (count > 0) {
                    const seatCodes = Array.from(selectedSeats).map(seat => seat.code);
                    selectedSeatsLabel.textContent = seatCodes.join(', ');
                    totalPriceLabel.textContent = formatRupiah(count * ticketPrice);

                    checkoutBtn.disabled = false;
                    checkoutBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
                    checkoutBtn.classList.add('bg-cinema-red', 'text-white', 'hover:bg-red-700', 'cursor-pointer');
                } else {
                    selectedSeatsLabel.textContent = 'Belum ada';
                    totalPriceLabel.textContent = 'Rp 0';

                    checkoutBtn.disabled = true;
                    checkoutBtn.classList.add('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
                    checkoutBtn.classList.remove('bg-cinema-red', 'text-white', 'hover:bg-red-700', 'cursor-pointer');
                }
            }

            seatElements.forEach(seat => {
                seat.addEventListener('click', function() {
                    const id = this.getAttribute('data-seat-id');
                    const code = this.getAttribute('data-seat-code');

                    let found = false;
                    for (const item of selectedSeats) {
                        if (item.id === id) {
                            selectedSeats.delete(item);
                            found = true;
                            break;
                        }
                    }

                    if (found) {
                        this.classList.remove('bg-cinema-red', 'border-cinema-red', 'text-white', 'selected');
                        this.classList.add('bg-white', 'border-gray-300', 'text-cinema-dark');
                    } else {
                        if (selectedSeats.size >= 5) {
                            warningDialog.showModal();
                            return;
                        }

                        selectedSeats.add({ id: id, code: code });
                        this.classList.add('bg-cinema-red', 'border-cinema-red', 'text-white', 'selected');
                        this.classList.remove('bg-white', 'border-gray-300', 'text-cinema-dark');
                    }

                    updateSummary();
                });
            });

            function toggleInstitution() {
                if (typeInstansi.checked) {
                    institutionWrapper.classList.remove('hidden');
                    institutionInput.setAttribute('required', 'required');
                } else {
                    institutionWrapper.classList.add('hidden');
                    institutionInput.removeAttribute('required');
                    institutionInput.value = '';
                }
            }

            typeUmum.addEventListener('change', toggleInstitution);
            typeInstansi.addEventListener('change', toggleInstitution);

            checkoutBtn.addEventListener('click', function() {
                if (selectedSeats.size === 0) return;

                hiddenSeatsContainer.innerHTML = '';

                const seatCodes = [];
                selectedSeats.forEach(seat => {
                    seatCodes.push(seat.code);

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'seat_ids[]';
                    input.value = seat.id;
                    hiddenSeatsContainer.appendChild(input);
                });

                modalSeatsSummary.textContent = seatCodes.join(', ');
                modalPriceSummary.textContent = formatRupiah(selectedSeats.size * ticketPrice);

                formErrorAlert.classList.add('hidden');
                bookingForm.reset();
                toggleInstitution();

                bookingDialog.showModal();
            });

            function closeDialog() {
                bookingDialog.close();
            }

            closeDialogBtn.addEventListener('click', closeDialog);
            cancelDialogBtn.addEventListener('click', closeDialog);
            warningCloseBtn.addEventListener('click', function() {
                warningDialog.close();
            });

            // Submit form lalu langsung arahkan ke halaman Invoice (status: Menunggu Pembayaran)
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();

                formErrorAlert.classList.add('hidden');
                formErrorMessage.textContent = '';

                submitSpinner.classList.remove('hidden');
                submitBookingBtn.disabled = true;
                submitBtnText.textContent = 'Memproses...';

                const formData = new FormData(bookingForm);

                fetch(bookingForm.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(async response => {
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'Terjadi kesalahan saat memproses pemesanan.');
                        }

                        return data;
                    })
                    .then(data => {
                        submitBtnText.textContent = 'Menuju Invoice...';
                        if (data.invoice_url) {
                            window.location.href = data.invoice_url;
                        } else {
                            window.location.reload();
                        }
                    })
                    .catch(error => {
                        formErrorMessage.textContent = error.message;
                        formErrorAlert.classList.remove('hidden');
                        submitSpinner.classList.add('hidden');
                        submitBookingBtn.disabled = false;
                        submitBtnText.textContent = 'Konfirmasi';
                    });
            });
        });
    </script>
</x-app-layout>