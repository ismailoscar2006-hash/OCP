<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Console administrateur</h2>
    </x-slot>

    <div class="page-shell space-y-8 py-8 sm:py-10">
        <p class="max-w-2xl text-sm text-slate-400">
            Vue d’ensemble des ressources AirSafi : zones, stations, mesures, météo et alertes actives.
        </p>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Zones</p>
                <p class="mt-2 text-3xl font-black text-white">{{ $zonesCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stations</p>
                <p class="mt-2 text-3xl font-black text-white">{{ $stationsCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Polluants</p>
                <p class="mt-2 text-3xl font-black text-white">{{ $pollutantsCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mesures (total)</p>
                <p class="mt-2 text-3xl font-black text-teal-300">{{ $measurementsCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Météo (lignes)</p>
                <p class="mt-2 text-3xl font-black text-white">{{ $weatherRowsCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5 ring-1 ring-rose-500/30">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-300/90">Alertes actives</p>
                <p class="mt-2 text-3xl font-black text-rose-300">{{ $activeAlertsCount }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Zones rouges (carte)</p>
                <p class="mt-2 text-3xl font-black text-rose-400">{{ $criticalMapZones }}</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mesures aujourd’hui</p>
                <p class="mt-2 text-3xl font-black text-violet-300">{{ $measurementsToday }}</p>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Raccourcis</h3>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('admin.zones.index') }}" class="btn-secondary">Zones</a>
                <a href="{{ route('admin.stations.index') }}" class="btn-secondary">Stations</a>
                <a href="{{ route('admin.pollutants.index') }}" class="btn-secondary">Polluants</a>
                <a href="{{ route('admin.thresholds.index') }}" class="btn-secondary">Seuils</a>
                <a href="{{ route('admin.measurements.index') }}" class="btn-secondary">Mesures</a>
                <a href="{{ route('admin.weather.index') }}" class="btn-secondary">Météo</a>
                <a href="{{ route('admin.alerts.index') }}" class="btn-primary">Alertes</a>
            </div>
        </div>
    </div>
</x-app-layout>
