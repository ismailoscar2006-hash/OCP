<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AirSafi') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800|syne:600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="airsafi-shell min-h-screen text-slate-100 antialiased">
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute inset-0 bg-gradient-to-br from-air-midnight via-air-deep to-air-midnight"></div>
            <div class="absolute left-1/4 top-0 h-72 w-72 rounded-full bg-teal-500/15 blur-[100px]"></div>
            <div class="absolute bottom-0 right-1/4 h-80 w-80 rounded-full bg-sky-500/10 blur-[110px]"></div>
        </div>

        <div class="relative flex min-h-screen" x-data="{ sidebarOpen: false }">
            @include('layouts.navigation')

            <div
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-sm lg:hidden"
                style="display: none;"
                @click="sidebarOpen = false"
            ></div>

            <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
                @isset($header)
                    <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-teal-400/35 to-transparent"></div>
                        <div class="flex items-center gap-3 px-4 py-3 sm:gap-4 sm:px-6 lg:px-8">
                            <button
                                type="button"
                                class="inline-flex rounded-xl border border-white/10 bg-white/5 p-2 text-slate-200 transition hover:border-teal-400/30 hover:bg-white/10 lg:hidden"
                                @click="sidebarOpen = true"
                                aria-label="Ouvrir le menu"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div class="min-w-0 flex-1">
                                {{ $header }}
                            </div>
                            <div class="shrink-0">
                                @include('layouts.admin-user-menu')
                            </div>
                        </div>
                    </header>
                @else
                    <div class="sticky top-0 z-30 flex justify-end border-b border-white/10 bg-slate-950/70 px-4 py-3 backdrop-blur-xl sm:px-6 lg:px-8">
                        @include('layouts.admin-user-menu')
                    </div>
                @endisset

                <main class="relative flex-1 pb-12">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <div
            id="airsafi-alert-box"
            class="airsafi-alert-box airsafi-alert-box--hidden"
            role="status"
            aria-live="polite"
            aria-atomic="true"
        ></div>
    </body>
</html>
