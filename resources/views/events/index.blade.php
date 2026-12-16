<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <h1 class="font-display font-extrabold text-3xl text-cinema-dark tracking-tight">
                {{ __('Daftar Cinema Events') }}
            </h1>
            <div class="flex items-center gap-3">
                <a href="{{ route('events.trash') }}"
                    class="group inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-xl font-display font-bold text-sm text-gray-700 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-900 transition-all duration-150">
                    <svg class="h-4 w-4 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Recycle Bin</span>
                </a>
                <a href="{{ route('events.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-cinema-red border border-transparent rounded-xl font-display font-bold text-sm text-white hover:bg-rose-600 hover:shadow-lg hover:shadow-rose-500/20 active:scale-95 transition-all duration-150">
                    <span>+ Tambah Event</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            @if (session('success'))
                <div
                    class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-xs flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-cinema-red rounded-r-lg shadow-xs flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($events->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200">
                    <div class="p-16 text-center flex flex-col items-center justify-center">
                        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-display font-bold text-cinema-dark mb-2">Belum Ada Event Film</h3>
                        <p class="text-gray-500 max-w-md mx-auto mb-8">Mulai dengan menambahkan event film baru ke
                            jadwal penayangan Anda untuk mulai menjual tiket kepada pelanggan.</p>
                        <a href="{{ route('events.create') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-cinema-red border border-transparent rounded-xl font-display font-bold text-sm text-white hover:bg-rose-600 hover:shadow-lg hover:shadow-rose-500/20 active:scale-95 transition-all duration-150">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Buat Event Pertama
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    @foreach ($events as $event)
                        @php
                            $total = $event->total_seats;
                            $booked = $event->booked_seats_count;
                            $percentage = $total > 0 ? round(($booked / $total) * 100) : 0;
                        @endphp

                        <div
                            class="group flex flex-col sm:flex-row bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-xl hover:shadow-cinema-dark/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden relative">

                            <!-- Left Side (Details) -->
                            <div class="flex-1 p-6 relative">
                                <!-- Status Badge -->
                                <div class="absolute top-6 right-6">
                                    @if ($percentage >= 100)
                                        <span
                                            class="px-3 py-1 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-100">
                                            SOLD OUT
                                        </span>
                                    @elseif($percentage >= 80)
                                        <span
                                            class="px-3 py-1 bg-orange-50 text-orange-600 text-xs font-bold rounded-full border border-orange-100">
                                            ALMOST FULL
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-full border border-emerald-100">
                                            AVAILABLE
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="flex flex-col items-center justify-center w-12 h-12 bg-cinema-red/10 text-cinema-red rounded-xl">
                                        <span
                                            class="text-sm font-bold leading-none">{{ $event->show_time->translatedFormat('d') }}</span>
                                        <span
                                            class="text-[10px] font-bold uppercase tracking-wider">{{ $event->show_time->translatedFormat('M') }}</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">
                                            {{ $event->show_time->translatedFormat('l') }}
                                        </div>
                                        <div class="text-xs font-mono font-medium text-gray-500">
                                            {{ $event->show_time->translatedFormat('H:i') }} WIB
                                        </div>
                                    </div>
                                </div>

                                <h3 class="text-xl font-display font-extrabold text-cinema-dark mb-2 pr-20 line-clamp-2"
                                    title="{{ $event->title }}">
                                    {{ $event->title }}
                                </h3>

                                @if ($event->description)
                                    <p class="text-sm text-gray-500 line-clamp-2 mb-6 pr-4"
                                        title="{{ $event->description }}">
                                        {{ $event->description }}
                                    </p>
                                @else
                                    <div class="h-10 mb-6"></div>
                                @endif

                                <!-- Stats Grid -->
                                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1.5">
                                            Tata Letak</p>
                                        <div
                                            class="flex items-center gap-1.5 text-sm font-mono font-semibold text-gray-700">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                            </svg>
                                            <span>{{ $event->seat_rows }} &times; {{ $event->seat_columns }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                                                Kapasitas</p>
                                            <span
                                                class="text-[10px] font-bold {{ $percentage >= 80 ? 'text-orange-500' : 'text-gray-500' }}">{{ $booked }}/{{ $total }}</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-500 {{ $percentage >= 100 ? 'bg-red-500' : ($percentage >= 80 ? 'bg-orange-500' : 'bg-cinema-red') }}"
                                                style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider / Stub separator -->
                            <div class="relative flex sm:flex-col items-center justify-center z-10">
                                <!-- Dashed Line -->
                                <div
                                    class="absolute w-full h-px sm:h-full sm:w-px border-t-2 sm:border-t-0 sm:border-l-2 border-dashed border-gray-200">
                                </div>
                                <!-- Semi-circle Cutouts for true ticket feel -->
                                <div
                                    class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 sm:top-0 sm:left-0 sm:-translate-x-1/2 sm:-translate-y-1/2 w-6 h-6 bg-[#f3f4f6] rounded-full border border-gray-200 hidden sm:block shadow-[inset_0_-1px_0_rgba(229,231,235,1)]">
                                </div>
                                <div
                                    class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 sm:bottom-0 sm:left-0 sm:-translate-x-1/2 sm:translate-y-1/2 w-6 h-6 bg-[#f3f4f6] rounded-full border border-gray-200 hidden sm:block shadow-[inset_0_1px_0_rgba(229,231,235,1)]">
                                </div>
                            </div>

                            <!-- Right Side (Stub / Action) -->
                            <div class="w-full sm:w-56 bg-gray-50 p-6 flex flex-col justify-between relative z-0">
                                <div class="text-center sm:text-right mb-6">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Harga
                                        Tiket</p>
                                    <p class="text-2xl font-mono font-bold text-cinema-dark tracking-tight">
                                        <span
                                            class="text-sm text-gray-400 font-sans font-medium mr-1">Rp</span>{{ number_format($event->ticket_price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="space-y-2 mt-auto">
                                    <a href="{{ route('events.show', $event->id) }}"
                                        class="flex items-center justify-center w-full px-4 py-2.5 bg-cinema-dark text-white text-sm font-bold rounded-xl hover:bg-gray-800 focus:ring-4 focus:ring-gray-200 transition-all duration-200 active:scale-95 group/btn">
                                        <svg class="w-4 h-4 mr-2 text-gray-400 group-hover/btn:text-white transition-colors"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                        </svg>
                                        Beli / POS
                                    </a>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('events.edit', $event->id) }}"
                                            class="flex items-center justify-center px-3 py-2 bg-white border border-gray-200 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                                            Edit
                                        </a>
                                        <button type="button"
                                            data-action="{{ route('events.destroy', $event->id) }}"
                                            data-event-title="{{ $event->title }}"
                                            class="delete-event-btn w-full flex items-center justify-center px-3 py-2 bg-white border border-gray-200 text-red-600 text-xs font-bold rounded-xl hover:bg-red-50 hover:border-red-200 hover:text-red-700 transition-all duration-200 cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                                <!-- Barcode decorative -->
                                <div
                                    class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-[40%] -rotate-90 opacity-[0.03] pointer-events-none hidden sm:block">
                                    <svg class="w-32 h-16" viewBox="0 0 100 20" preserveAspectRatio="none">
                                        <rect x="0" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="4" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="7" y="0" width="3" height="20" fill="currentColor" />
                                        <rect x="12" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="15" y="0" width="4" height="20" fill="currentColor" />
                                        <rect x="21" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="25" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="28" y="0" width="3" height="20" fill="currentColor" />
                                        <rect x="33" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="37" y="0" width="4" height="20" fill="currentColor" />
                                        <rect x="43" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="46" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="50" y="0" width="3" height="20" fill="currentColor" />
                                        <rect x="55" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="58" y="0" width="4" height="20" fill="currentColor" />
                                        <rect x="64" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="68" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="71" y="0" width="3" height="20" fill="currentColor" />
                                        <rect x="76" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="80" y="0" width="4" height="20" fill="currentColor" />
                                        <rect x="86" y="0" width="1" height="20" fill="currentColor" />
                                        <rect x="89" y="0" width="2" height="20" fill="currentColor" />
                                        <rect x="93" y="0" width="3" height="20" fill="currentColor" />
                                        <rect x="98" y="0" width="2" height="20" fill="currentColor" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <dialog id="delete-confirm-dialog"
        class="backdrop:bg-black/60 bg-white rounded-3xl shadow-2xl border border-gray-150 p-6 sm:p-8 w-[calc(100%-2rem)] max-w-sm focus:outline-none transition-all duration-300 fixed inset-0 m-auto">
        <div class="text-center space-y-4">
            <div class="mx-auto w-12 h-12 bg-red-50 text-cinema-red rounded-full flex items-center justify-center border border-red-200 shadow-xs">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <h3 class="font-black text-lg text-cinema-dark font-display">Hapus Event Film?</h3>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">Apakah Anda yakin ingin menghapus film <span id="delete-event-title" class="font-bold text-cinema-dark"></span>? Film akan dipindahkan ke Recycle Bin.</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" id="cancel-delete-btn"
                    class="flex-1 py-3 bg-white border border-gray-300 text-gray-700 font-extrabold rounded-2xl hover:bg-gray-50 transition-all duration-200 uppercase tracking-widest text-xs cursor-pointer">
                    Batal
                </button>
                <form id="delete-confirm-form" method="POST" class="flex-1 m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full py-3 bg-cinema-red hover:bg-red-700 text-white font-extrabold rounded-2xl transition-all duration-200 uppercase tracking-widest text-xs shadow-sm cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteDialog = document.getElementById('delete-confirm-dialog');
            const deleteForm = document.getElementById('delete-confirm-form');
            const deleteEventTitle = document.getElementById('delete-event-title');
            const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
            const deleteButtons = document.querySelectorAll('.delete-event-btn');

            deleteButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const actionUrl = this.getAttribute('data-action');
                    const eventTitle = this.getAttribute('data-event-title');
                    
                    deleteForm.action = actionUrl;
                    deleteEventTitle.textContent = eventTitle;
                    deleteDialog.showModal();
                });
            });

            cancelDeleteBtn.addEventListener('click', function() {
                deleteDialog.close();
            });

            // Close when clicking backdrop
            deleteDialog.addEventListener('click', function(event) {
                const rect = deleteDialog.getBoundingClientRect();
                const isInDialog = (rect.top <= event.clientY && event.clientY <= rect.top + rect.height &&
                    rect.left <= event.clientX && event.clientX <= rect.left + rect.width);
                if (!isInDialog) {
                    deleteDialog.close();
                }
            });
        });
    </script>

    <x-footer-credit />
</x-app-layout>
