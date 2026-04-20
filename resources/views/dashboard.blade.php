<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="page-shell py-12">
        <div class="glass-card card-glow max-w-2xl rounded-2xl p-8">
            <p class="text-slate-200">{{ __("You're logged in!") }}</p>
            <p class="mt-4 text-sm text-slate-400">Accédez aux outils AirSafi depuis le menu ou les raccourcis ci-dessous.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('map.index') }}" class="btn-secondary">Carte</a>
                <a href="{{ route('reports.index') }}" class="btn-primary">Rapports</a>
            </div>
        </div>
    </div>
</x-app-layout>
