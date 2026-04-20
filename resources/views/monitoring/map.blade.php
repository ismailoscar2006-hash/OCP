<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="page-title">Carte — Safi &amp; zone OCP</h2>
                <p class="mt-1 text-sm text-slate-400">Scénarios S1–S4, couleurs synchronisées avec le moteur de décision. La couche chaude (dégradé vert → jaune → orange → rouge) combine le statut des zones et les dernières mesures des stations. Mise à jour automatique.</p>
            </div>
        </div>
    </x-slot>

    <div class="page-shell space-y-5 py-8 sm:py-10">
        <div class="flex flex-wrap gap-2 text-xs font-medium text-slate-400 sm:gap-3">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Vert — sûr
            </span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                <span class="h-2 w-2 rounded-full bg-amber-400"></span> Jaune — vigilance
            </span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                <span class="h-2 w-2 rounded-full bg-orange-500"></span> Orange — pré-alerte
            </span>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5">
                <span class="h-2 w-2 rounded-full bg-rose-500"></span> Rouge — danger
            </span>
            <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-slate-300">
                <span class="h-3 w-12 rounded-full bg-gradient-to-r from-emerald-700 via-amber-500 to-rose-600 ring-1 ring-white/15"></span>
                Dégradé carte — intensité (zones + mesures)
            </span>
        </div>

        <div class="glass-card card-glow overflow-hidden rounded-2xl border border-white/10 p-4 sm:p-5">
            <div id="map" class="h-[min(72vh,620px)] min-h-[320px] w-full overflow-hidden rounded-xl ring-1 ring-white/10"></div>
        </div>
    </div>
    <script>
        window.__AIRSafiMapBounds = @json(config('airsafi_map.bounds'));
    </script>
    @vite(['resources/js/map.js'])
</x-app-layout>
