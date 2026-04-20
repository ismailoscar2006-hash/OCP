<x-dropdown align="right" width="48" contentClasses="border border-white/10 bg-slate-950/98 py-1 shadow-2xl shadow-black/50 ring-1 ring-white/10 backdrop-blur-xl">
    <x-slot name="trigger">
        <button type="button" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-slate-200 transition hover:border-teal-400/30 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-teal-500/25">
            <span class="hidden max-w-[10rem] truncate sm:inline">{{ Auth::user()->name }}</span>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-teal-500/20 text-xs font-bold text-teal-200 ring-1 ring-teal-400/30">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </span>
            <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
    </x-slot>
    <x-slot name="content">
        <div class="border-b border-white/10 px-4 py-3 sm:hidden">
            <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
            <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
        </div>
        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-dropdown-link :href="route('logout')"
                onclick="event.preventDefault(); this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-dropdown-link>
        </form>
    </x-slot>
</x-dropdown>
