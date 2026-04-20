<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Tableau de bord</h2>
    </x-slot>

    @php
        $risk = $decision['risk'] ?? '';
        $riskClass = match ($risk) {
            'green' => 'risk-green',
            'yellow' => 'risk-yellow',
            'orange' => 'risk-orange',
            'red' => 'risk-red',
            'blue' => 'risk-blue',
            default => 'risk-blue',
        };
        $scenario = $decision['scenario'] ?? 'S2';
        [$bannerClass, $bannerIcon, $bannerLabel] = match ($scenario) {
            'S1' => ['border-emerald-400/45 bg-emerald-500/15', 'check', 'SAFE'],
            'S2' => ['border-amber-300/45 bg-amber-500/15', 'info', 'CAUTION'],
            'S3' => ['border-orange-400/45 bg-orange-500/15', 'warn', 'ALERT'],
            'S4' => ['border-rose-400/50 bg-rose-500/20', 'danger', 'DANGER'],
            default => ['border-sky-300/45 bg-sky-500/15', 'info', 'STATUS'],
        };
        $pollutantLabel = $latestMeasurement?->pollutant?->name;
        $pollutantUnit = $latestMeasurement?->pollutant?->unit;
    @endphp

    <div class="page-shell space-y-8 py-8 sm:space-y-10 sm:py-10">
        <div id="airsafi-sync-indicator" class="pointer-events-none fixed bottom-5 right-5 z-50 translate-y-2 opacity-0 transition duration-300 sm:bottom-8 sm:right-8" aria-live="polite" aria-atomic="true">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-slate-950/90 px-4 py-2 text-xs font-semibold text-teal-100 shadow-lg shadow-black/40 backdrop-blur-md">
                <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-teal-400/70 border-t-transparent" aria-hidden="true"></span>
                Mise à jour des données…
            </span>
        </div>

        {{-- 1. Scénario, risque, consigne (pleine largeur) --}}
        <section id="live-scenario-banner" class="rounded-3xl border-2 p-6 shadow-md transition duration-200 hover:brightness-[1.02] sm:p-8 lg:p-10 {{ $bannerClass }}">
            <div class="flex flex-col gap-6">
                <div class="flex min-w-0 flex-1 items-start gap-4 sm:gap-5">
                    <div class="mt-1 inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-black/20 transition duration-200 hover:bg-black/30 sm:h-14 sm:w-14">
                        @if ($bannerIcon === 'check')
                            <svg class="h-6 w-6 text-emerald-200 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        @elseif ($bannerIcon === 'danger')
                            <svg class="h-6 w-6 text-rose-200 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.66 18h16.68a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z" />
                            </svg>
                        @elseif ($bannerIcon === 'warn')
                            <svg class="h-6 w-6 text-orange-200 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M5.07 18h13.86c.93 0 1.5-1 1.03-1.8L13.03 4.2a1.2 1.2 0 00-2.06 0L4.04 16.2A1.2 1.2 0 005.07 18z" />
                            </svg>
                        @else
                            <svg class="h-6 w-6 text-amber-200 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 space-y-4">
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                            <span class="inline-flex items-center rounded-full border border-white/20 bg-black/25 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-slate-200">
                                {{ $bannerLabel }} · {{ $scenario }}
                            </span>
                            <span class="font-mono text-xs font-semibold uppercase tracking-wider text-slate-400">Scénario</span>
                            <span id="live-scenario" class="font-mono text-sm font-bold text-white">{{ $decision['scenario'] }}</span>
                            <span class="hidden h-4 w-px bg-white/15 sm:inline" aria-hidden="true"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Niveau de risque</span>
                            <span id="live-risk-wrap" class="risk-badge {{ $riskClass }}"><span id="live-risk">Risk: {{ $risk }}</span></span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Consigne</p>
                            <h1 id="live-decision" class="mt-2 text-xl font-extrabold leading-tight text-white sm:text-2xl lg:text-3xl">
                                {{ $decision['decision'] }}
                            </h1>
                            <p id="live-explanation" class="mt-3 max-w-3xl text-sm leading-relaxed text-slate-200/90 sm:text-base">
                                {{ $decision['explanation'] }}
                            </p>
                            <p class="mt-4 text-xs text-slate-500">Données rafraîchies : <span id="live-updated" class="font-mono text-slate-400">—</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Métriques : émission, vent, pression --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
            <div id="airsafi-card-emission" class="glass-card rounded-2xl border border-white/5 p-5 transition duration-200 hover:border-teal-500/25 hover:shadow-lg sm:p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Émission @if ($pollutantLabel) ({{ $pollutantLabel }}) @endif</span>
                <p class="mt-3 font-mono text-2xl font-bold tracking-tight text-teal-200 sm:text-3xl">
                    <span id="live-emission-val">{{ $latestMeasurement?->value ?? '—' }}</span>@if ($pollutantUnit)<span class="ml-1.5 text-base font-semibold text-teal-300/90 sm:text-lg">{{ $pollutantUnit }}</span>@endif
                </p>
            </div>
            <div id="airsafi-card-wind" class="glass-card rounded-2xl border border-white/5 p-5 transition duration-200 hover:border-teal-500/25 hover:shadow-lg sm:p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Vent</span>
                <p id="live-wind-speed" class="mt-3 font-mono text-2xl font-bold text-white sm:text-3xl">{{ $latestWeather?->wind_speed ?? '—' }}</p>
                <p class="mt-2 text-sm text-slate-400">Direction : <span id="live-wind-dir">{{ $latestWeather?->wind_direction ?? '—' }}</span></p>
            </div>
            <div id="airsafi-card-pressure" class="glass-card rounded-2xl border border-white/5 p-5 transition duration-200 hover:border-teal-500/25 hover:shadow-lg sm:p-6 sm:col-span-2 lg:col-span-1">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pression</span>
                <p id="live-pressure" class="mt-3 font-mono text-2xl font-bold text-white sm:text-3xl">{{ $latestWeather?->pressure ?? '—' }}</p>
            </div>
        </div>

        {{-- 3. Graphique | Alertes --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8 lg:items-stretch">
            <div id="airsafi-chart-panel" class="glass-card card-glow flex flex-col rounded-2xl border border-white/5 p-5 transition duration-200 hover:border-white/10 sm:p-6 lg:col-span-7 xl:col-span-8">
                <h3 class="mb-4 font-display text-sm font-bold uppercase tracking-wider text-slate-400">Tendances émission &amp; pression</h3>
                <div class="relative h-[min(18rem,42vw)] min-h-[14rem] w-full sm:h-72 sm:min-h-[16rem] lg:min-h-[18rem]">
                    <canvas id="airChart" height="120" class="h-full max-h-[320px] w-full"></canvas>
                </div>
            </div>
            <div id="airsafi-alerts-panel" class="glass-card flex flex-col rounded-2xl border border-white/5 p-5 transition duration-200 hover:border-rose-500/20 hover:shadow-lg sm:p-6 lg:col-span-5 xl:col-span-4">
                <h3 class="mb-4 font-display text-sm font-bold uppercase tracking-wider text-slate-400">Alertes actives</h3>
                <ul id="airsafi-alerts-list" class="flex-1 space-y-3 overflow-y-auto text-sm" style="max-height: min(28rem, 55vh);">
                    @forelse ($alerts as $alert)
                        <li class="rounded-xl border border-rose-500/30 bg-rose-950/25 p-3 text-slate-200 transition duration-150 hover:border-rose-400/40">
                            <strong class="text-rose-300">{{ strtoupper($alert->level) }}</strong> — {{ $alert->message }}
                        </li>
                    @empty
                        <li class="text-slate-500" data-empty-alerts>Aucune alerte active.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- 4. Carte (même logique que la page Carte) --}}
        <section class="space-y-4">
            <div class="flex flex-wrap gap-2 text-xs font-medium text-slate-400 sm:gap-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 transition hover:bg-white/10">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Vert — normal
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 transition hover:bg-white/10">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span> Ambre — vigilance
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 transition hover:bg-white/10">
                    <span class="h-2 w-2 rounded-full bg-orange-500"></span> Orange — pré-alerte
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 transition hover:bg-white/10">
                    <span class="h-2 w-2 rounded-full bg-rose-500"></span> Rouge — critique
                </span>
                <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300 transition hover:bg-white/10">
                    <span class="h-3 w-12 rounded-full bg-gradient-to-r from-emerald-700 via-amber-500 to-rose-600 ring-1 ring-white/15"></span>
                    Carte — dégradé chaleur (zones + mesures)
                </span>
            </div>
            <div class="glass-card card-glow overflow-hidden rounded-2xl border border-white/10 p-4 transition duration-200 hover:border-white/15 sm:p-5">
                <div id="map" class="h-[min(62vh,520px)] min-h-[280px] w-full overflow-hidden rounded-xl ring-1 ring-white/10 sm:min-h-[320px]"></div>
            </div>
        </section>
    </div>

    <script>
        window.__AIRSafiMapBounds = @json(config('airsafi_map.bounds'));
    </script>
    @vite(['resources/js/dashboard.js', 'resources/js/map.js'])
</x-app-layout>
