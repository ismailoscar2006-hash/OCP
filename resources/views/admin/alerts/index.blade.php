<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Alertes</h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-sm text-slate-400">
            Les alertes actives peuvent être marquées comme résolues une fois l’incident traité.
        </p>

        <div class="space-y-4">
            @forelse ($alerts as $alert)
                @php
                    $isCritical = $alert->level === 'critical';
                    $isDanger = $alert->level === 'danger';
                @endphp
                <div
                    class="glass-card flex flex-wrap items-start justify-between gap-4 rounded-2xl p-5 ring-1 transition
                    @if ($isCritical) ring-rose-500/40 bg-rose-950/20
                    @elseif ($isDanger) ring-rose-400/30 bg-rose-950/10
                    @else ring-amber-500/25 bg-amber-950/10 @endif"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            {{ $alert->zone?->name ?? 'Zone' }} — {{ strtoupper($alert->level) }}
                        </p>
                        <p class="mt-2 text-sm text-slate-200">{{ $alert->message }}</p>
                        <p class="mt-2 text-xs text-slate-500">
                            {{ $alert->created_at->format('d/m/Y H:i') }} —
                            <span class="font-semibold text-slate-400">{{ $alert->status }}</span>
                        </p>
                    </div>
                    @if ($alert->status === \App\Models\Alert::STATUS_ACTIVE)
                        <form method="POST" action="{{ route('admin.alerts.update', $alert) }}" class="shrink-0">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ \App\Models\Alert::STATUS_RESOLVED }}">
                            <button type="submit" class="btn-secondary text-sm">Résoudre</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="glass-card rounded-2xl py-16 text-center text-sm text-slate-500">
                    Aucune alerte enregistrée.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
