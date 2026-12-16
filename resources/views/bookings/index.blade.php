<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="font-display font-extrabold text-3xl text-cinema-dark tracking-tight leading-tight">
                    {{ __('Riwayat Pemesanan Tiket') }}
                </h1>
                <p class="text-sm text-slate-500 mt-1 font-sans">Kelola dan pantau seluruh transaksi POS resepsionis
                    cinema Anda.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('events.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-slate-200 rounded-xl font-display font-bold text-sm text-slate-700 hover:bg-slate-50 active:bg-slate-100 transition duration-200 shadow-sm/35">
                    <i data-lucide="arrow-left" class="h-4 w-4 mr-2 text-slate-400"></i>
                    Daftar Film
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Stats Overview Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1: Total Transaksi -->
                <div
                    class="bg-white border border-gray-150/80 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.015)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:border-gray-300 flex items-center space-x-4 transition duration-300">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-slate-600">
                        <i data-lucide="clipboard-list" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Transaksi</p>
                        <p class="text-2xl font-extrabold text-cinema-dark mt-0.5 tracking-tight">
                            {{ number_format($stats['total_transactions']) }}</p>
                        <p class="text-[10.5px] text-gray-500 mt-0.5">Pemesanan tercatat</p>
                    </div>
                </div>

                <!-- Card 2: Tiket Terjual Aktif -->
                <div
                    class="bg-white border border-gray-150/80 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.015)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:border-blue-200 flex items-center space-x-4 transition duration-300">
                    <div class="p-3.5 rounded-xl bg-blue-50/50 border border-blue-100/50 text-blue-600">
                        <i data-lucide="ticket" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tiket Aktif</p>
                        <p class="text-2xl font-extrabold text-cinema-dark mt-0.5 tracking-tight text-blue-600">
                            {{ number_format($stats['total_tickets']) }}</p>
                        <p class="text-[10.5px] text-gray-500 mt-0.5">Kursi bioskop terisi</p>
                    </div>
                </div>

                <!-- Card 3: Tiket Dibatalkan -->
                <div
                    class="bg-white border border-gray-150/80 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.015)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:border-red-200 flex items-center space-x-4 transition duration-300">
                    <div class="p-3.5 rounded-xl bg-red-50/50 border border-red-100/50 text-cinema-red">
                        <i data-lucide="ticket-x" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tiket Batal</p>
                        <p class="text-2xl font-extrabold text-cinema-red mt-0.5 tracking-tight">
                            {{ number_format($stats['cancelled_tickets']) }}</p>
                        <p class="text-[10.5px] text-gray-500 mt-0.5">Refund / pembatalan</p>
                    </div>
                </div>

                <!-- Card 4: Pendapatan -->
                <div
                    class="bg-gradient-to-br from-white to-green-50/20 border border-gray-150/80 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.015)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:border-green-200 flex items-center space-x-4 transition duration-300">
                    <div class="p-3.5 rounded-xl bg-green-50 border border-green-100 text-green-600">
                        <i data-lucide="banknote" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pendapatan Kotor</p>
                        <p class="text-2xl font-extrabold text-green-700 mt-0.5 tracking-tight">Rp
                            {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                        <p class="text-[10.5px] text-gray-500 mt-0.5">Penjualan tiket aktif</p>
                    </div>
                </div>
            </div>

            <!-- Filters & Search Section -->
            <div class="bg-white border border-gray-150 rounded-2xl p-6 shadow-xs">
                <form method="GET" action="{{ route('bookings.index') }}"
                    class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-end">
                    <!-- Search Input -->
                    <div class="lg:col-span-6">
                        <x-input-label for="search" value="Cari Pemesan atau Kode Transaksi"
                            class="mb-1.5 text-xs font-bold text-slate-500 uppercase tracking-wider" />
                        <div class="relative">
                            <x-text-input id="search" name="search" type="text"
                                class="block w-full pl-10 focus:ring-4 focus:ring-cinema-red/10 focus:border-cinema-red transition-all duration-300"
                                placeholder="Ketik nama tamu, instansi, atau ID booking..."
                                value="{{ request('search') }}" />
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="search" class="h-4.5 w-4.5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Event Select Filter -->
                    <div class="lg:col-span-4">
                        <x-input-label for="event_id" value="Filter Berdasarkan Film/Event"
                            class="mb-1.5 text-xs font-bold text-slate-500 uppercase tracking-wider" />
                        <div class="relative">
                            <select id="event_id" name="event_id"
                                class="w-full px-4 py-3 bg-cinema-surface border border-gray-200 rounded-2xl text-cinema-dark text-sm font-semibold placeholder:text-gray-400 focus:outline-none focus:border-cinema-red focus:ring-4 focus:ring-cinema-red/10 transition-all duration-300 block appearance-none pr-10">
                                <option value="">Semua Film / Event</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}"
                                        {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                @endforeach
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Button & Reset -->
                    <div class="lg:col-span-2 flex space-x-2 w-full">
                        <button type="submit"
                            class="flex-1 inline-flex justify-center items-center px-4 py-3 bg-cinema-dark border border-transparent rounded-2xl font-bold text-sm text-white hover:bg-slate-800 active:bg-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-100 transition duration-200 cursor-pointer">
                            Filter
                        </button>
                        @if (request('search') || request('event_id'))
                            <a href="{{ route('bookings.index') }}"
                                class="inline-flex justify-center items-center p-3 bg-slate-50 border border-gray-200 rounded-2xl font-bold text-sm text-gray-600 hover:bg-slate-100 hover:text-cinema-dark active:bg-gray-200 focus:outline-none transition duration-200"
                                title="Reset filter">
                                <i data-lucide="rotate-ccw" class="h-5 w-5"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Booking list table -->
            <div
                class="bg-white overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.015)] sm:rounded-2xl border border-gray-150">
                @if ($transactions->isEmpty())
                    <div class="p-16 text-center">
                        <div
                            class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center mx-auto text-gray-400 mb-4">
                            <i data-lucide="inbox" class="h-8 w-8"></i>
                        </div>
                        <h3 class="text-base font-bold text-cinema-dark">Tidak Ada Transaksi</h3>
                        <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">
                            @if (request('search') || request('event_id'))
                                Tidak ditemukan data transaksi dengan kriteria pencarian yang Anda masukkan.
                            @else
                                Belum ada riwayat transaksi pemesanan tiket POS dari kasir Anda.
                            @endif
                        </p>
                        @if (request('search') || request('event_id'))
                            <div class="mt-4">
                                <a href="{{ route('bookings.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-slate-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-slate-200 transition">
                                    Lihat Semua Riwayat
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200/80">
                            <thead>
                                <tr
                                    class="bg-slate-50/70 border-b border-gray-150 text-slate-500 uppercase text-[10.5px] tracking-wider font-extrabold">
                                    <th scope="col" class="px-6 py-4.5 text-left">Booking ID</th>
                                    <th scope="col" class="px-6 py-4.5 text-left">Waktu Transaksi</th>
                                    <th scope="col" class="px-6 py-4.5 text-left">Data Tamu</th>
                                    <th scope="col" class="px-6 py-4.5 text-left">Event / Film</th>
                                    <th scope="col" class="px-6 py-4.5 text-center">Tiket / Kursi</th>
                                    <th scope="col" class="px-6 py-4.5 class text-right">Total Bayar</th>
                                    <th scope="col" class="px-6 py-4.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100 text-sm">
                                @foreach ($transactions as $transaction)
                                    @php
                                        $activeSeats = $transaction->tickets->whereNull('cancelled_at');
                                        $cancelledSeats = $transaction->tickets->whereNotNull('cancelled_at');
                                        $totalPrice = $transaction->total_tickets * $transaction->event->ticket_price;
                                    @endphp
                                    <tr class="hover:bg-slate-50/40 transition-colors duration-150">
                                        <!-- Booking ID -->
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center space-x-1.5">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full {{ $activeSeats->isEmpty() ? 'bg-red-400' : 'bg-green-400' }}"
                                                    title="{{ $activeSeats->isEmpty() ? 'Seluruh tiket dibatalkan' : 'Pemesanan aktif' }}"></span>
                                                <span class="font-mono text-xs font-bold text-gray-700 tracking-wider">
                                                    #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>
                                        </td>

                                        <!-- Waktu Transaksi -->
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="font-bold text-cinema-dark text-[13px]">
                                                {{ $transaction->created_at->translatedFormat('d M Y') }}</div>
                                            <div
                                                class="inline-flex items-center font-mono text-[10.5px] text-gray-500 mt-1 bg-slate-50 px-1.5 py-0.5 rounded border border-gray-100">
                                                <i data-lucide="clock" class="h-3 w-3 mr-1.5 text-gray-400"></i>
                                                {{ $transaction->created_at->translatedFormat('H:i') }} WIB
                                            </div>
                                        </td>

                                        <!-- Data Tamu -->
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="font-bold text-cinema-dark tracking-tight text-[14px]">
                                                {{ $transaction->guest_name }}</div>
                                            @if ($transaction->guest_type->value === 'instansi')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10.5px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 mt-1.5">
                                                    <i data-lucide="building"
                                                        class="h-3 w-3 mr-1.5 text-indigo-500"></i>
                                                    {{ $transaction->institution_name }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10.5px] font-bold bg-slate-50 text-slate-600 border border-slate-200 mt-1.5">
                                                    <i data-lucide="user" class="h-3 w-3 mr-1.5 text-slate-400"></i>
                                                    Umum
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Event / Film -->
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div
                                                class="font-bold text-cinema-dark max-w-xs truncate text-[14px] tracking-tight">
                                                {{ $transaction->event->title }}</div>
                                            <div class="text-gray-500 text-[11px] mt-1.5 flex items-center">
                                                <i data-lucide="calendar"
                                                    class="h-3.5 w-3.5 mr-1.5 text-gray-400"></i>
                                                {{ $transaction->event->show_time->translatedFormat('d M Y - H:i') }}
                                            </div>
                                        </td>

                                        <!-- Tiket / Kursi -->
                                        <td class="px-6 py-5 text-center whitespace-nowrap">
                                            @if ($activeSeats->isNotEmpty())
                                                <div
                                                    class="flex flex-wrap justify-center gap-1.5 max-w-[220px] mx-auto">
                                                    @foreach ($activeSeats as $ticket)
                                                        <!-- Custom premium Cinema ticket look stub -->
                                                        <span
                                                            class="relative inline-flex items-center justify-center px-2 py-0.5 text-xs font-mono font-bold bg-rose-50 text-cinema-red border border-rose-200 border-dashed rounded-md shadow-2xs overflow-hidden"
                                                            title="Tiket Kursi {{ $ticket->seat->seat_code }} (Aktif)">
                                                            <!-- Notch left -->
                                                            <span
                                                                class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-1.5 bg-white border-r border-rose-200 rounded-r-full"></span>
                                                            {{ $ticket->seat->seat_code }}
                                                            <!-- Notch right -->
                                                            <span
                                                                class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-1.5 bg-white border-l border-rose-200 rounded-l-full"></span>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if ($cancelledSeats->isNotEmpty())
                                                <div
                                                    class="flex flex-wrap justify-center gap-1.5 max-w-[220px] mx-auto mt-2 border-t border-dashed border-gray-150 pt-2">
                                                    @foreach ($cancelledSeats as $ticket)
                                                        <span
                                                            class="relative inline-flex items-center justify-center px-2 py-0.5 text-xs font-mono font-bold bg-slate-50 text-slate-400 border border-slate-200 border-dashed rounded-md line-through overflow-hidden"
                                                            title="Dibatalkan pada {{ $ticket->cancelled_at->translatedFormat('d M - H:i') }}">
                                                            <!-- Notch left -->
                                                            <span
                                                                class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-1.5 bg-white border-r border-slate-200 rounded-r-full"></span>
                                                            {{ $ticket->seat->seat_code }}
                                                            <!-- Notch right -->
                                                            <span
                                                                class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-1.5 bg-white border-l border-slate-200 rounded-l-full"></span>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Total Bayar -->
                                        <td class="px-6 py-5 whitespace-nowrap text-right">
                                            <div
                                                class="font-mono font-extrabold text-cinema-dark text-[15px] tracking-tight">
                                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                            </div>
                                            <div
                                                class="text-[10.5px] text-gray-500 font-bold mt-1 bg-slate-50 inline-block px-1.5 py-0.5 rounded border border-gray-100">
                                                {{ $transaction->total_tickets }} Kursi dipesan
                                            </div>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-6 py-5 whitespace-nowrap text-center">
                                            <a href="{{ route('bookings.invoice', $transaction->id) }}"
                                                class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-white border border-gray-250 rounded-xl hover:bg-slate-50 hover:text-cinema-dark hover:border-gray-400 focus:outline-none focus:ring-4 focus:ring-slate-100 transition-all duration-200 shadow-xs max-w-max mx-auto">
                                                <i data-lucide="eye" class="h-3.5 w-3.5 text-gray-500"></i>
                                                <span>Invoice & QR</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-slate-50/60 px-6 py-4.5 border-t border-gray-150">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
    <x-footer-credit />
</x-app-layout>
