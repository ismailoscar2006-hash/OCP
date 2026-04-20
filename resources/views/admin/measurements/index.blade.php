<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Mesures</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.measurements.store') }}" class="glass-card grid gap-4 rounded-2xl p-6 md:grid-cols-6">
            @csrf
            <div class="md:col-span-2">
                <label class="form-label" for="station_id">Station</label>
                <select id="station_id" name="station_id" class="form-input" required>
                    @foreach ($stations as $s)
                        <option value="{{ $s->id }}" @selected(old('station_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="form-label" for="pollutant_id">Polluant</label>
                <select id="pollutant_id" name="pollutant_id" class="form-input" required>
                    @foreach ($pollutants as $p)
                        <option value="{{ $p->id }}" @selected(old('pollutant_id') == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="value">Valeur</label>
                <input id="value" name="value" type="text" inputmode="decimal" class="form-input" required value="{{ old('value') }}" />
            </div>
            <div>
                <label class="form-label" for="measured_at">Date / heure</label>
                <input id="measured_at" name="measured_at" type="datetime-local" class="form-input" required value="{{ old('measured_at') }}" />
            </div>
            <div class="flex items-end md:col-span-6">
                <button type="submit" class="btn-primary">Enregistrer</button>
            </div>
        </form>

        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5 text-left text-xs font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Station</th>
                        <th class="px-5 py-4">Polluant</th>
                        <th class="px-5 py-4">Valeur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($measurements as $m)
                        <tr class="transition hover:bg-white/5">
                            <td class="px-5 py-4 text-slate-400">{{ $m->measured_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 font-medium text-white">{{ $m->station?->name ?? '—' }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $m->pollutant?->name ?? '—' }}</td>
                            <td class="px-5 py-4 font-mono text-teal-200/90">{{ $m->value }} {{ $m->pollutant?->unit ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-slate-500">Les 30 dernières mesures sont affichées.</p>
    </div>
</x-app-layout>
