<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Rapports</h2>
    </x-slot>

    <div class="page-shell space-y-8 py-8 sm:py-10">
        @if (session('success'))
            <div class="rounded-xl border border-teal-500/30 bg-teal-950/30 px-4 py-3 text-sm text-teal-100">
                {{ session('success') }}
            </div>
        @endif

        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Décision actuelle (S1–S4)</h3>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs uppercase text-slate-500">Scénario</p>
                    <p class="text-lg font-black text-white">{{ $decision['scenario'] }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase text-slate-500">Niveau (couleur)</p>
                    <p class="text-lg font-black capitalize text-teal-200">{{ $decision['risk'] }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs uppercase text-slate-500">Consigne</p>
                    <p class="text-sm text-slate-200">{{ $decision['decision'] }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs uppercase text-slate-500">Explication</p>
                    <p class="text-sm text-slate-400">{{ $decision['explanation'] }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="POST" action="{{ route('reports.generate') }}">
                @csrf
                <button class="btn-primary" type="submit">Générer PDF + Excel (CSV)</button>
            </form>
            <p class="text-xs text-slate-500">Le CSV s’ouvre dans Excel (UTF-8).</p>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-slate-400">Rapports générés</h3>
            <ul class="space-y-3 text-sm">
                @forelse ($reports as $report)
                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 transition hover:border-teal-400/25">
                        <div>
                            <p class="font-semibold text-white">{{ $report->title }}</p>
                            <p class="text-xs text-slate-500">{{ $report->report_date?->format('Y-m-d') }}</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @if ($report->file_path)
                                <a class="text-sm font-semibold text-teal-300 underline decoration-teal-500/50 hover:text-teal-200" href="{{ asset('storage/'.$report->file_path) }}" target="_blank" rel="noopener">PDF</a>
                            @endif
                            @if ($report->excel_path)
                                <a class="text-sm font-semibold text-sky-300 underline decoration-sky-500/50 hover:text-sky-200" href="{{ asset('storage/'.$report->excel_path) }}" target="_blank" rel="noopener">Excel (CSV)</a>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="text-slate-500">Aucun rapport pour le moment.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
