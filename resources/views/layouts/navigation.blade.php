@php
    $navLinkBase = 'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-150';
    $navInactive = 'text-slate-400 hover:bg-slate-800/80 hover:text-white';
    $navActive = 'bg-teal-500/15 text-teal-200 shadow-sm ring-1 ring-teal-400/35';
@endphp

<aside
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-800 bg-slate-900 transition-transform duration-200 ease-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : ''"
>
    <div class="relative flex h-16 shrink-0 items-center justify-center border-b border-slate-800 px-4">
        <a
            href="{{ route('dashboard') }}"
            class="flex shrink-0 items-center gap-2 sm:gap-3"
            @click="sidebarOpen = false"
        >
            <x-application-logo class="shrink-0" />
            <span class="font-display text-sm font-bold tracking-tight text-white">AIRSAFI</span>
        </a>
        <button
            type="button"
            class="absolute end-2 top-1/2 z-10 -translate-y-1/2 rounded-lg p-2 text-slate-400 transition hover:bg-slate-800 hover:text-white lg:hidden"
            @click="sidebarOpen = false"
            aria-label="Fermer le menu"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <a
            href="{{ route('dashboard') }}"
            @click="sidebarOpen = false"
            class="{{ $navLinkBase }} {{ request()->routeIs('dashboard') ? $navActive : $navInactive }}"
        >
            <svg class="h-5 w-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            {{ __('Dashboard') }}
        </a>

        <a
            href="{{ route('map.index') }}"
            @click="sidebarOpen = false"
            class="{{ $navLinkBase }} {{ request()->routeIs('map.index') ? $navActive : $navInactive }}"
        >
            <svg class="h-5 w-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
            </svg>
            Carte
        </a>

        <a
            href="{{ route('reports.index') }}"
            @click="sidebarOpen = false"
            class="{{ $navLinkBase }} {{ request()->routeIs('reports.*') ? $navActive : $navInactive }}"
        >
            <svg class="h-5 w-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Rapports
        </a>

        @auth
            @if (Auth::user()->isResponsible())
                <a
                    href="{{ route('admin.alerts.index') }}"
                    @click="sidebarOpen = false"
                    class="{{ $navLinkBase }} {{ request()->routeIs('admin.alerts.*') ? $navActive : $navInactive }}"
                >
                    <span class="relative inline-flex shrink-0">
                        <svg class="h-5 w-5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        @if ($activeAlertsCount > 0)
                            <span class="absolute -right-1.5 -top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-slate-900">
                                {{ $activeAlertsCount > 99 ? '99+' : $activeAlertsCount }}
                            </span>
                        @endif
                    </span>
                    Alertes
                </a>

                <a
                    href="{{ route('admin.dashboard') }}"
                    @click="sidebarOpen = false"
                    class="{{ $navLinkBase }} {{ request()->routeIs('admin.*') && ! request()->routeIs('admin.alerts.*') ? $navActive : $navInactive }}"
                >
                    <svg class="h-5 w-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Responsable
                </a>
            @endif
        @endauth

        <a
            href="{{ route('profile.edit') }}"
            @click="sidebarOpen = false"
            class="{{ $navLinkBase }} {{ request()->routeIs('profile.edit') ? $navActive : $navInactive }}"
        >
            <svg class="h-5 w-5 shrink-0 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            {{ __('Profile') }}
        </a>
    </nav>

    <div class="shrink-0 border-t border-slate-800 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-400 transition hover:bg-slate-800 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</aside>
