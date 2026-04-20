<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Station {{ $station->name }}</h2>
    </x-slot>

    <div class="mx-auto max-w-lg px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.stations.update', $station) }}" class="glass-card space-y-5 rounded-2xl p-8">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label" for="zone_id">Zone</label>
                <select id="zone_id" name="zone_id" class="form-input" required>
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}" @selected(old('zone_id', $station->zone_id) == $z->id)>{{ $z->name }}</option>
                    @endforeach
                </select>
                @error('zone_id')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label" for="name">Nom</label>
                <input id="name" name="name" value="{{ old('name', $station->name) }}" class="form-input" required maxlength="100" />
                @error('name')
                    <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="form-label" for="latitude">Latitude</label>
                    <input id="latitude" name="latitude" value="{{ old('latitude', $station->latitude) }}" class="form-input" required />
                </div>
                <div>
                    <label class="form-label" for="longitude">Longitude</label>
                    <input id="longitude" name="longitude" value="{{ old('longitude', $station->longitude) }}" class="form-input" required />
                </div>
            </div>
            @error('latitude')
                <p class="text-sm text-rose-300">{{ $message }}</p>
            @enderror
            @error('longitude')
                <p class="text-sm text-rose-300">{{ $message }}</p>
            @enderror
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Mettre à jour</button>
                <a href="{{ route('admin.stations.index') }}" class="btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</x-app-layout>
