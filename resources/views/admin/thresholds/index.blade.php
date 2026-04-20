<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Seuils</h2>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.thresholds.store') }}" class="glass-card flex flex-wrap items-end gap-4 rounded-2xl p-6">
            @csrf
            <div class="min-w-[12rem] flex-1">
                <label class="form-label" for="pollutant_id">Polluant</label>
                <select id="pollutant_id" name="pollutant_id" class="form-input" required>
                    @foreach ($pollutants as $p)
                        <option value="{{ $p->id }}" @selected(old('pollutant_id') == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-40">
                <label class="form-label" for="max_value">Valeur max</label>
                <input id="max_value" name="max_value" type="text" inputmode="decimal" class="form-input" placeholder="75" required value="{{ old('max_value') }}" />
            </div>
            <button type="submit" class="btn-primary">Enregistrer / mettre à jour</button>
        </form>

        <div class="glass-card divide-y divide-white/10 rounded-2xl">
            @foreach ($thresholds as $t)
                <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4">
                    <div>
                        <p class="font-semibold text-white">{{ $t->pollutant?->name ?? 'Polluant non assigné' }}</p>
                        <p class="text-sm text-slate-400">Seuil max : <span class="font-mono text-teal-700">{{ $t->max_value }}</span></p>
                    </div>
                    <a href="{{ route('admin.thresholds.edit', $t) }}" class="btn-secondary text-sm">Modifier</a>
                </div>
            @endforeach
            @if ($thresholds->isEmpty())
                <p class="px-6 py-12 text-center text-sm text-slate-500">Aucun seuil défini.</p>
            @endif
        </div>
    </div>
</x-app-layout>
