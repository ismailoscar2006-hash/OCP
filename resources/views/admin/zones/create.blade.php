<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Nouvelle zone</h2>
    </x-slot>

    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.zones.store') }}" class="glass-card space-y-5 rounded-2xl p-8">
            @csrf
            <div>
                <label class="form-label" for="name">Nom (ex. S1)</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-input" required maxlength="50" />
                @error('name')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="risk_level">Niveau de risque</label>
                <select id="risk_level" name="risk_level" class="form-input" required>
                    @foreach (['low' => 'Faible', 'medium' => 'Moyen', 'high' => 'Élevé', 'critical' => 'Critique'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('risk_level', 'low') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('risk_level')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <a href="{{ route('admin.zones.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
