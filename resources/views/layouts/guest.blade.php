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
    <body class="airsafi-shell min-h-screen text-slate-100">
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute inset-0 bg-gradient-to-br from-air-midnight via-air-deep to-air-midnight"></div>
            <div class="absolute left-1/4 top-0 h-72 w-72 rounded-full bg-violet-600/25 blur-[100px]"></div>
            <div class="absolute bottom-0 right-1/4 h-80 w-80 rounded-full bg-teal-500/20 blur-[110px]"></div>
            <div class="absolute left-1/2 top-1/2 h-[min(80vw,28rem)] w-[min(80vw,28rem)] -translate-x-1/2 -translate-y-1/2 rounded-full bg-teal-500/5 blur-3xl"></div>
        </div>

        <x-airsafi-navbar />

        <div class="flex min-h-screen flex-col items-center justify-center px-4 pb-10 pt-24 sm:px-6 sm:pb-10 sm:pt-28">
            <div class="glass-card card-glow relative w-full max-w-md overflow-hidden rounded-3xl p-8 sm:p-10">
                <div class="pointer-events-none absolute -right-20 -top-20 h-40 w-40 rounded-full bg-teal-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-36 w-36 rounded-full bg-violet-500/15 blur-3xl"></div>
                <div class="relative">{{ $slot }}</div>
            </div>

            <x-back-home />
        </div>
    </body>
</html>
