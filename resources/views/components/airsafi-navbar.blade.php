@props([
    'showDiscoverLinks' => false,
])

@php
    $isDash = request()->routeIs('dashboard');
    $isMap = request()->routeIs('map.index');
    $isReports = request()->routeIs('reports.*');
    $centerBase = 'navbar-airsafi-link whitespace-nowrap';
    $centerActive = 'navbar-airsafi-link navbar-airsafi-link--active';
    $landingHash = static fn (string $id): string => request()->routeIs('home') ? '#'.$id : url('/#'.$id);
@endphp

<header
    x-data="{ mobileOpen: false, discoverOpen: false }"
    @keydown.escape.window="mobileOpen = false; discoverOpen = false"
    class="navbar-airsafi-shell fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-4 sm:pt-4 lg:px-6"
    role="banner"
>
    <nav
        class="navbar-airsafi-bar mx-auto max-w-7xl rounded-2xl px-3 py-3 sm:px-5 sm:py-3.5 lg:px-6"
        aria-label="Navigation principale"
    >
        <div class="flex w-full flex-wrap items-center justify-between gap-y-3 lg:flex-nowrap lg:gap-4">
            {{-- Left: hamburger + logo --}}
            <div class="flex min-w-0 flex-1 items-center gap-2 sm:gap-3 lg:flex-none lg:shrink-0">
                <button
                    type="button"
                    class="inline-flex shrink-0 rounded-xl border border-white/10 bg-white/5 p-2 text-slate-200 transition hover:border-teal-400/35 hover:bg-white/10 lg:hidden"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="airsafi-nav-mobile"
                >
                    <span class="sr-only">Ouvrir le menu</span>
                    <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-cloak x-show="mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="navbar-brand-glow group min-w-0" id="top">
                    <x-application-logo
                        img-class="h-9 w-auto max-h-10 object-contain object-left sm:h-10 sm:max-h-11 transition duration-300 group-hover:brightness-110"
                    />
                </a>
            </div>

            {{-- Center (desktop) --}}
            <div class="order-last hidden w-full min-w-0 justify-center gap-0.5 lg:order-none lg:flex lg:w-auto lg:flex-1 xl:gap-1">
                <a href="{{ route('dashboard') }}" class="{{ $isDash ? $centerActive : $centerBase }}">
                    Tableau de bord
                </a>
                <a href="{{ route('map.index') }}" class="{{ $isMap ? $centerActive : $centerBase }}">
                    Carte
                </a>
                <a href="{{ route('reports.index') }}" class="{{ $isReports ? $centerActive : $centerBase }}">
                    Rapports
                </a>

                @if ($showDiscoverLinks)
                    <div class="relative" @click.outside="discoverOpen = false">
                        <button
                            type="button"
                            class="{{ $centerBase }} inline-flex items-center gap-1"
                            :class="discoverOpen ? 'navbar-airsafi-link--active' : ''"
                            @click="discoverOpen = !discoverOpen"
                            :aria-expanded="discoverOpen.toString()"
                        >
                            Le projet
                            <svg class="h-4 w-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            x-cloak
                            x-show="discoverOpen"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute left-1/2 top-full z-50 mt-2 w-52 -translate-x-1/2 rounded-xl border border-white/10 bg-slate-950/95 py-1.5 shadow-2xl ring-1 ring-white/10 backdrop-blur-xl"
                        >
                            <a href="{{ $landingHash('apropos') }}" class="block px-4 py-2 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">À propos</a>
                            <a href="{{ $landingHash('risques') }}" class="block px-4 py-2 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Risques</a>
                            <a href="{{ $landingHash('prevention') }}" class="block px-4 py-2 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Prévention</a>
                            <a href="{{ $landingHash('fonctionnalites') }}" class="block px-4 py-2 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Fonctionnalités</a>
                            <a href="{{ $landingHash('acces') }}" class="block px-4 py-2 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">Accès</a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right --}}
            <div class="flex shrink-0 items-center justify-end gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="navbar-btn-auth navbar-btn-auth--solid text-sm">Tableau de bord</a>
                @else
                    <a href="{{ route('login') }}" class="navbar-btn-auth navbar-btn-auth--ghost px-3 sm:px-4">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="navbar-btn-auth navbar-btn-auth--solid">Créer un compte</a>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Mobile panel --}}
        <div
            id="airsafi-nav-mobile"
            x-cloak
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-3 border-t border-white/10 pt-3 lg:hidden"
        >
            <div class="flex flex-col gap-1">
                <a href="{{ route('dashboard') }}" class="{{ $isDash ? $centerActive : $centerBase }}" @click="mobileOpen = false">{{ __('Dashboard') }}</a>
                <a href="{{ route('map.index') }}" class="{{ $isMap ? $centerActive : $centerBase }}" @click="mobileOpen = false">Carte</a>
                <a href="{{ route('reports.index') }}" class="{{ $isReports ? $centerActive : $centerBase }}" @click="mobileOpen = false">Rapports</a>
                @if ($showDiscoverLinks)
                    <p class="px-3 pt-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Le projet</p>
                    <a href="{{ $landingHash('apropos') }}" class="navbar-airsafi-link pl-4" @click="mobileOpen = false">À propos</a>
                    <a href="{{ $landingHash('risques') }}" class="navbar-airsafi-link pl-4" @click="mobileOpen = false">Risques</a>
                    <a href="{{ $landingHash('prevention') }}" class="navbar-airsafi-link pl-4" @click="mobileOpen = false">Prévention</a>
                    <a href="{{ $landingHash('fonctionnalites') }}" class="navbar-airsafi-link pl-4" @click="mobileOpen = false">Fonctionnalités</a>
                    <a href="{{ $landingHash('acces') }}" class="navbar-airsafi-link pl-4" @click="mobileOpen = false">Accès</a>
                @endif
                @guest
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="navbar-btn-auth navbar-btn-auth--solid mt-3 w-full justify-center" @click="mobileOpen = false">Créer un compte</a>
                    @endif
                @endguest
            </div>
        </div>
    </nav>
</header>
