<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ThreadPilot') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-teks-gelap antialiased bg-bg-halaman">
        <div class="min-h-screen flex flex-col items-center justify-center py-10 px-4">
            {{ $slot }}
        </div>
        <x-cookie-banner />
    </body>
</html>
