<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tiket Bioskop') }} - Staff Gateway</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-cinema-surface text-cinema-dark min-h-screen flex flex-col items-center justify-center p-4 selection:bg-cinema-red selection:text-white">
        <div class="w-full max-w-md mx-auto">
            {{ $slot }}
        </div>
    </body>
</html>
