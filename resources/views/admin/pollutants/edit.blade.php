<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">{{ $pollutant->name }}</h2>
    </x-slot>

    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.pollutants.update', $pollutant) }}" class="glass-card space-y-5 rounded-2xl p-8">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label" for="name">Nom</label>
                <input id="name" name="name" value="{{ old('name', $pollutant->name) }}" class="form-input" required maxlength="100" />
                @error('name')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="unit">Unité</label>
                <input id="unit" name="unit" value="{{ old('unit', $pollutant->unit) }}" class="form-input" required maxlength="20" />
                @error('unit')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.pollutants.index') }}" class="btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
