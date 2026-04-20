<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Zone {{ $zone->name }}</h2>
    </x-slot>

    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.zones.update', $zone) }}" class="glass-card space-y-5 rounded-2xl p-8">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label" for="name">Nom</label>
                <input id="name" name="name" value="{{ old('name', $zone->name) }}" class="form-input" required maxlength="50" />
                @error('name')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="risk_level">Niveau de risque</label>
                <select id="risk_level" name="risk_level" class="form-input" required>
                    @foreach (['low' => 'Faible', 'medium' => 'Moyen', 'high' => 'Élevé', 'critical' => 'Critique'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('risk_level', $zone->risk_level) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <p class="text-xs text-slate-500">La carte est recalculée automatiquement après chaque mesure.</p>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.zones.index') }}" class="btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
