<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tiket Bioskop') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased bg-cinema-surface text-cinema-dark min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 md:p-8 selection:bg-cinema-red selection:text-white">

    <!-- The Ticket Container -->
    <div
        class="relative w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-gray-150 flex flex-col md:flex-row transition-all duration-300 hover:shadow-2xl overflow-hidden">

        <!-- Left Side: Main Ticket (App Info) -->
        <div class="flex-1 p-6 sm:p-10 flex flex-col justify-between space-y-8">
            <div>
                <!-- Ticket Header/Badges -->
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/image/logo.png') }}" alt="Logo CIPUT" class="h-8 w-8 object-contain rounded-full border border-gray-200 shadow-2xs">
                        <span
                            class="bg-cinema-red text-white text-[9px] sm:text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-widest">
                            GUEST PASS
                        </span>
                    </div>
                    <span class="text-[10px] sm:text-[11px] text-gray-400 font-bold uppercase tracking-widest">
                        CIPUT COMMUNITY
                    </span>
                </div>

                <!-- App Details -->
                <div class="space-y-4">
                    <div class="text-cinema-red text-xs font-bold uppercase tracking-wider">Now Showing • Online
                        Ticketing</div>
                    <h1 class="text-4xl sm:text-5xl font-display font-black tracking-tight text-cinema-dark">
                        CIPUT CINEMA
                    </h1>
                    <p class="text-gray-500 text-sm sm:text-base leading-relaxed font-medium">
                        Sistem pemesanan tiket bioskop online yang praktis, cepat, dan aman.
                    </p>
                </div>
            </div>

            <!-- Billing Block / Movie Credits Style Footer -->
            <div class="border-t border-gray-100 pt-6">
                <div class="text-[9px] sm:text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-2">Developed
                    By</div>
                <div
                    class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-cinema-dark font-extrabold uppercase tracking-wide">
                    <span class="flex items-center">
                        <svg class="w-3.5 h-3.5 text-cinema-red mr-1.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="2" ry="2"></rect>
                            <line x1="7" y1="2" x2="7" y2="22"></line>
                            <line x1="17" y1="2" x2="17" y2="22"></line>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <line x1="2" y1="7" x2="7" y2="7"></line>
                            <line x1="2" y1="17" x2="7" y2="17"></line>
                            <line x1="17" y1="17" x2="22" y2="17"></line>
                            <line x1="17" y1="7" x2="22" y2="7"></line>
                        </svg>
                        <span>Lead Dev: <a href="{{ config('cinema.developer.lead.url') }}"
                                class="inline-flex items-center text-cinema-red hover:text-cinema-red/80 ml-0.5"
                                target="_blank">
                                <svg class="w-3 h-3 mr-1 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                {{ config('cinema.developer.lead.name') }}
                            </a></span>
                    </span>
                    <span class="text-gray-300">|</span>
                    <span class="flex items-center">
                        <svg class="w-3.5 h-3.5 text-cinema-red mr-1.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Co Dev: <a href="{{ config('cinema.developer.co.url') }}"
                                class="inline-flex items-center text-cinema-red hover:text-cinema-red/80 ml-0.5"
                                target="_blank">
                                <svg class="w-3 h-3 mr-1 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                {{ config('cinema.developer.co.name') }}
                            </a></span>
                    </span>
                    <span class="text-gray-300">|</span>
                    <span class="flex items-center">
                        <svg class="w-3.5 h-3.5 text-cinema-red mr-1.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                        <span>Cinema App: <span
                                class="text-gray-500 ml-0.5 font-mono">{{ config('cinema.developer.app_version') }}</span></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Ticket Tear-off Divider (Vertical for desktop) -->
        <div class="hidden md:flex flex-col items-center justify-between relative py-6">
            <!-- Top notch -->
            <div class="absolute -top-3 w-6 h-6 rounded-full bg-cinema-surface border-b border-gray-150"></div>
            <!-- Dashed line -->
            <div class="w-[2px] h-full border-l-2 border-dashed border-gray-200"></div>
            <!-- Bottom notch -->
            <div class="absolute -bottom-3 w-6 h-6 rounded-full bg-cinema-surface border-t border-gray-150"></div>
        </div>

        <!-- Ticket Tear-off Divider (Horizontal for mobile) -->
        <div class="md:hidden flex items-center justify-between relative px-6 w-full">
            <!-- Left notch -->
            <div class="absolute -left-3 w-6 h-6 rounded-full bg-cinema-surface border-r border-gray-150"></div>
            <!-- Dashed line -->
            <div class="h-[2px] w-full border-t-2 border-dashed border-gray-200"></div>
            <!-- Right notch -->
            <div class="absolute -right-3 w-6 h-6 rounded-full bg-cinema-surface border-l border-gray-150"></div>
        </div>

        <!-- Right Side: Ticket Stub (Actions) -->
        <div
            class="w-full md:w-80 bg-gray-50/50 p-6 sm:p-10 flex flex-col justify-between items-center text-center space-y-8">
            <div class="w-full space-y-6 flex-1 flex flex-col justify-center">
                <!-- Barcode Graphic -->
                <div class="flex flex-col items-center space-y-2">
                    <div class="bg-white p-4 rounded-xl border border-gray-200/60 shadow-sm flex flex-col items-center">
                        <!-- CSS Barcode -->
                        <div class="flex h-10 items-stretch gap-[2px] w-48">
                            <div class="bg-cinema-dark w-1"></div>
                            <div class="bg-cinema-dark w-[2px]"></div>
                            <div class="bg-transparent w-[3px]"></div>
                            <div class="bg-cinema-dark w-[3px]"></div>
                            <div class="bg-cinema-dark w-1"></div>
                            <div class="bg-transparent w-[1px]"></div>
                            <div class="bg-cinema-dark w-[2px]"></div>
                            <div class="bg-transparent w-[2px]"></div>
                            <div class="bg-cinema-dark w-1"></div>
                            <div class="bg-cinema-dark w-[1px]"></div>
                            <div class="bg-transparent w-[3px]"></div>
                            <div class="bg-cinema-dark w-[2px]"></div>
                            <div class="bg-cinema-dark w-[4px]"></div>
                            <div class="bg-transparent w-[1px]"></div>
                            <div class="bg-cinema-dark w-[2px]"></div>
                            <div class="bg-cinema-dark w-1"></div>
                            <div class="bg-transparent w-[2px]"></div>
                            <div class="bg-cinema-dark w-[3px]"></div>
                            <div class="bg-cinema-dark w-[1px]"></div>
                            <div class="bg-transparent w-[3px]"></div>
                            <div class="bg-cinema-dark w-[4px]"></div>
                            <div class="bg-cinema-dark w-[2px]"></div>
                        </div>
                        <span
                            class="text-[9px] font-mono tracking-[0.2em] mt-1.5 text-gray-500 uppercase">TIKET-BIOSKOP-2026</span>
                    </div>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Scan & Verify</span>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3 w-full">
                    

                    <a href="{{ route('login') }}"
    class="w-full bg-black text-white border border-gray-200 font-extrabold text-xs uppercase tracking-widest py-4 px-6 rounded-2xl hover:bg-gray-900 transition-all duration-200 flex justify-center items-center gap-2 cursor-pointer shadow-sm">
    <span>Masuk Staf (Admin)</span>
</a>
                </div>
            </div>

            <!-- Ticket Footer of Stub -->
            <div
                class="w-full text-center text-[10px] text-gray-400 font-bold uppercase tracking-wider pt-4 border-t border-gray-100 md:border-t-0">
                GUEST GATEWAY
            </div>
        </div>

    </div>

</body>

</html>
