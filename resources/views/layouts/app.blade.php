<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CineTix') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>
    </head>
    <body class="font-sans antialiased bg-slate-50/60 text-slate-900 selection:bg-cinema-red selection:text-white">
        <div class="min-h-screen pb-12">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="relative pt-10 pb-6 overflow-hidden">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <!-- Premium Breadcrumb / Micro-accent -->
                        <div class="flex items-center gap-2 mb-3 text-xs font-bold tracking-widest text-cinema-red uppercase font-display">
                            <span>Cinema POS</span>
                            <span class="text-slate-300">/</span>
                            <span class="text-slate-500 font-medium">
                                @if(request()->routeIs('events.*'))
                                    Events
                                @elseif(request()->routeIs('bookings.*'))
                                    Bookings
                                @elseif(request()->routeIs('tickets.*'))
                                    Tickets
                                @else
                                    {{ ucfirst(request()->segment(1) ?? 'Dashboard') }}
                                @endif
                            </span>
                        </div>
                        
                        <!-- Title Slot -->
                        <div class="relative z-10 font-display">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                lucide.createIcons();
            });
            // Support Livewire or other dynamic content updates if needed
            window.addEventListener('update-lucide', () => {
                lucide.createIcons();
            });
        </script>
    </body>
</html>


