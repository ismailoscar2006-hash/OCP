<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Seuil — {{ $threshold->pollutant?->name ?? 'à compléter' }}</h2>
    </x-slot>

    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.thresholds.update', $threshold) }}" class="glass-card space-y-5 rounded-2xl p-8">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label" for="pollutant_id">Polluant</label>
                <select id="pollutant_id" name="pollutant_id" class="form-input" required>
                    @foreach ($pollutants as $p)
                        <option value="{{ $p->id }}" @selected(old('pollutant_id', $threshold->pollutant_id) == $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="max_value">Valeur max</label>
                <input id="max_value" name="max_value" type="text" inputmode="decimal" value="{{ old('max_value', $threshold->max_value) }}" class="form-input" required />
                @error('max_value')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.thresholds.index') }}" class="btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
