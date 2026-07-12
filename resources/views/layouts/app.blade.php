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
    <body class="font-sans antialiased bg-bg-halaman">
        <div class="min-h-screen p-0 lg:p-8">
            <div x-data="{ sidebarOpen: false }" class="lg:max-w-[1440px] mx-auto bg-white lg:rounded-card lg:shadow-card overflow-hidden flex min-h-screen lg:min-h-[calc(100vh-4rem)] relative">

                {{-- Mobile topbar --}}
                <div class="lg:hidden fixed top-0 left-0 right-0 h-14 flex items-center gap-3 px-4 border-b border-border bg-white z-20">
                    <button type="button" @click="sidebarOpen = true" class="p-2 -ml-2" aria-label="Buka menu">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 6H20M4 12H20M4 18H20" stroke="#16202B" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                    <div class="text-[15px] font-extrabold text-teks-gelap">ThreadPilot</div>
                </div>

                {{-- Overlay --}}
                <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
                     class="lg:hidden fixed inset-0 bg-black/40 z-30"></div>

                {{-- Sidebar (slide-in on mobile, static on desktop) --}}
                <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                     class="fixed lg:static inset-y-0 left-0 z-40 transition-transform duration-200 ease-in-out">
                    <livewire:layout.sidebar />
                </div>

                <main class="flex-1 min-w-0 pt-14 lg:pt-0">
                    {{ $slot }}
                </main>
            </div>
        </div>
        <x-cookie-banner />
    </body>
</html>
