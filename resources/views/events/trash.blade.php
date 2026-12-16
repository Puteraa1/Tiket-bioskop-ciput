<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <h1 class="font-display font-extrabold text-3xl text-cinema-dark tracking-tight">
                {{ __('Recycle Bin - Cinema Events') }}
            </h1>
            <a href="{{ route('events.index') }}"
                class="group inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-xl font-display font-bold text-sm text-gray-700 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-900 transition-all duration-150">
                <svg class="h-4 w-4 text-gray-400 group-hover:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Daftar Event</span>
            </a>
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
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-display font-bold text-cinema-dark mb-2">Recycle Bin Kosong</h3>
                        <p class="text-gray-500 max-w-md mx-auto mb-8">Tidak ada data event film yang saat ini berada di keranjang sampah.</p>
                        <a href="{{ route('events.index') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-cinema-dark border border-transparent rounded-xl font-display font-bold text-sm text-white hover:bg-gray-800 transition-all duration-150">
                            Lihat Daftar Event Aktif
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
                            class="group flex flex-col sm:flex-row bg-white rounded-2xl border border-gray-250 shadow-sm opacity-90 hover:opacity-100 transition-all duration-300 overflow-hidden relative">

                            <!-- Left Side (Details) -->
                            <div class="flex-1 p-6 relative">
                                <div class="absolute top-6 right-6">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-bold rounded-full border border-gray-200">
                                        TERHAPUS
                                    </span>
                                </div>

                                <div class="flex items-center gap-3 mb-4">
                                    <div
                                        class="flex flex-col items-center justify-center w-12 h-12 bg-gray-100 text-gray-500 rounded-xl">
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
                                    <p class="text-sm text-gray-505 line-clamp-2 mb-6 pr-4"
                                        title="{{ $event->description }}">
                                        {{ $event->description }}
                                    </p>
                                @else
                                    <div class="h-10 mb-6"></div>
                                @endif

                                <!-- Stats Grid -->
                                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-105">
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
                                                class="text-[10px] font-bold text-gray-500">{{ $booked }}/{{ $total }}</span>
                                        </div>
                                        <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-gray-405 rounded-full transition-all duration-500"
                                                style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider / Stub separator -->
                            <div class="relative flex sm:flex-col items-center justify-center z-10">
                                <div
                                    class="absolute w-full h-px sm:h-full sm:w-px border-t-2 sm:border-t-0 sm:border-l-2 border-dashed border-gray-200">
                                </div>
                                <div
                                    class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 sm:top-0 sm:left-0 sm:-translate-x-1/2 sm:-translate-y-1/2 w-6 h-6 bg-[#f3f4f6] rounded-full border border-gray-200 hidden sm:block">
                                </div>
                                <div
                                    class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 sm:bottom-0 sm:left-0 sm:-translate-x-1/2 sm:translate-y-1/2 w-6 h-6 bg-[#f3f4f6] rounded-full border border-gray-200 hidden sm:block">
                                </div>
                            </div>

                            <!-- Right Side (Stub / Action) -->
                            <div class="w-full sm:w-56 bg-gray-50 p-6 flex flex-col justify-between relative z-0">
                                <div class="text-center sm:text-right mb-6">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Harga
                                        Tiket</p>
                                    <p class="text-2xl font-mono font-bold text-gray-600 tracking-tight">
                                        <span
                                            class="text-sm text-gray-400 font-sans font-medium mr-1">Rp</span>{{ number_format($event->ticket_price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="space-y-2 mt-auto">
                                    <!-- Restore Button -->
                                    <button type="button"
                                        data-action="{{ route('events.restore', $event->id) }}"
                                        data-event-title="{{ $event->title }}"
                                        class="restore-event-btn flex items-center justify-center w-full px-4 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-all duration-200 active:scale-95 cursor-pointer">
                                        Pulihkan (Restore)
                                    </button>

                                    <!-- Force Delete Button -->
                                    <button type="button"
                                        data-action="{{ route('events.force-delete', $event->id) }}"
                                        data-event-title="{{ $event->title }}"
                                        class="force-delete-event-btn w-full flex items-center justify-center px-3 py-2 bg-white border border-red-200 text-red-600 text-xs font-bold rounded-xl hover:bg-red-50 hover:text-red-700 transition-all duration-200 cursor-pointer">
                                        Hapus Permanen
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Restore Confirmation Dialog -->
    <dialog id="restore-confirm-dialog"
        class="backdrop:bg-black/60 bg-white rounded-3xl shadow-2xl border border-gray-150 p-6 sm:p-8 w-[calc(100%-2rem)] max-w-sm focus:outline-none transition-all duration-300 fixed inset-0 m-auto">
        <div class="text-center space-y-4">
            <div class="mx-auto w-12 h-12 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center border border-emerald-200 shadow-xs">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18.2" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <h3 class="font-black text-lg text-cinema-dark font-display">Pulihkan Event Film?</h3>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">Apakah Anda yakin ingin mengembalikan film <span id="restore-event-title" class="font-bold text-cinema-dark"></span> ke daftar penayangan aktif?</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" id="cancel-restore-btn"
                    class="flex-1 py-3 bg-white border border-gray-300 text-gray-700 font-extrabold rounded-2xl hover:bg-gray-50 transition-all duration-200 uppercase tracking-widest text-xs cursor-pointer">
                    Batal
                </button>
                <form id="restore-confirm-form" method="POST" class="flex-1 m-0">
                    @csrf
                    @method('PUT')
                    <button type="submit"
                        class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl transition-all duration-200 uppercase tracking-widest text-xs shadow-sm cursor-pointer">
                        Ya, Pulihkan
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    <!-- Force Delete Confirmation Dialog -->
    <dialog id="force-delete-confirm-dialog"
        class="backdrop:bg-black/60 bg-white rounded-3xl shadow-2xl border border-gray-150 p-6 sm:p-8 w-[calc(100%-2rem)] max-w-sm focus:outline-none transition-all duration-300 fixed inset-0 m-auto">
        <div class="text-center space-y-4">
            <div class="mx-auto w-12 h-12 bg-red-550 text-cinema-red rounded-full flex items-center justify-center border border-red-200 shadow-xs">
                <svg class="h-6 w-6 text-cinema-red" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div class="space-y-1.5">
                <h3 class="font-black text-lg text-cinema-dark font-display">Hapus Permanen?</h3>
                <p class="text-xs text-red-500 leading-relaxed font-bold">Peringatan: Tindakan ini tidak bisa dibatalkan!</p>
                <p class="text-xs text-gray-500 leading-relaxed font-medium">Apakah Anda yakin ingin menghapus film <span id="force-delete-event-title" class="font-bold text-cinema-dark"></span> secara permanen dari database beserta seluruh kursi dan riwayat tiket transaksinya?</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" id="cancel-force-delete-btn"
                    class="flex-1 py-3 bg-white border border-gray-300 text-gray-700 font-extrabold rounded-2xl hover:bg-gray-50 transition-all duration-200 uppercase tracking-widest text-xs cursor-pointer">
                    Batal
                </button>
                <form id="force-delete-confirm-form" method="POST" class="flex-1 m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full py-3 bg-cinema-red hover:bg-red-700 text-white font-extrabold rounded-2xl transition-all duration-200 uppercase tracking-widest text-xs shadow-sm cursor-pointer">
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Restore functionality
            const restoreDialog = document.getElementById('restore-confirm-dialog');
            const restoreForm = document.getElementById('restore-confirm-form');
            const restoreEventTitle = document.getElementById('restore-event-title');
            const cancelRestoreBtn = document.getElementById('cancel-restore-btn');
            const restoreButtons = document.querySelectorAll('.restore-event-btn');

            restoreButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const actionUrl = this.getAttribute('data-action');
                    const eventTitle = this.getAttribute('data-event-title');
                    
                    restoreForm.action = actionUrl;
                    restoreEventTitle.textContent = eventTitle;
                    restoreDialog.showModal();
                });
            });

            cancelRestoreBtn.addEventListener('click', function() {
                restoreDialog.close();
            });

            // Force Delete functionality
            const forceDeleteDialog = document.getElementById('force-delete-confirm-dialog');
            const forceDeleteForm = document.getElementById('force-delete-confirm-form');
            const forceDeleteEventTitle = document.getElementById('force-delete-event-title');
            const cancelForceDeleteBtn = document.getElementById('cancel-force-delete-btn');
            const forceDeleteButtons = document.querySelectorAll('.force-delete-event-btn');

            forceDeleteButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const actionUrl = this.getAttribute('data-action');
                    const eventTitle = this.getAttribute('data-event-title');
                    
                    forceDeleteForm.action = actionUrl;
                    forceDeleteEventTitle.textContent = eventTitle;
                    forceDeleteDialog.showModal();
                });
            });

            cancelForceDeleteBtn.addEventListener('click', function() {
                forceDeleteDialog.close();
            });

            // Close dialogs when clicking backdrop
            [restoreDialog, forceDeleteDialog].forEach(dialog => {
                dialog.addEventListener('click', function(event) {
                    const rect = dialog.getBoundingClientRect();
                    const isInDialog = (rect.top <= event.clientY && event.clientY <= rect.top + rect.height &&
                        rect.left <= event.clientX && event.clientX <= rect.left + rect.width);
                    if (!isInDialog) {
                        dialog.close();
                    }
                });
            });
        });
    </script>
</x-app-layout>
