<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Stations</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.stations.store') }}" class="glass-card grid gap-4 rounded-2xl p-6 md:grid-cols-5">
            @csrf
            <div class="md:col-span-1">
                <label class="form-label" for="zone_id">Zone</label>
                <select id="zone_id" name="zone_id" class="form-input" required>
                    @foreach ($zones as $z)
                        <option value="{{ $z->id }}">{{ $z->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label" for="name">Nom</label>
                <input id="name" name="name" class="form-input" placeholder="Station nord" required maxlength="100" value="{{ old('name') }}" />
            </div>
            <div>
                <label class="form-label" for="latitude">Latitude</label>
                <input id="latitude" name="latitude" type="text" inputmode="decimal" class="form-input" placeholder="32.30" required value="{{ old('latitude') }}" />
            </div>
            <div>
                <label class="form-label" for="longitude">Longitude</label>
                <input id="longitude" name="longitude" type="text" inputmode="decimal" class="form-input" placeholder="-9.23" required value="{{ old('longitude') }}" />
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary w-full md:w-auto">Ajouter</button>
            </div>
        </form>

        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5 text-left text-xs font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Nom</th>
                        <th class="px-5 py-4">Zone</th>
                        <th class="px-5 py-4">GPS</th>
                        <th class="px-5 py-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($stations as $s)
                        <tr class="transition hover:bg-white/5">
                            <td class="px-5 py-4 font-semibold text-white">{{ $s->name }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $s->zone->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $s->latitude }}, {{ $s->longitude }}</td>
                            <td class="px-5 py-4 text-end">
                                <a href="{{ route('admin.stations.edit', $s) }}" class="btn-ghost">Modifier</a>
                                <form action="{{ route('admin.stations.destroy', $s) }}" method="post" class="inline" onsubmit="return confirm('Supprimer cette station ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost text-rose-300 hover:text-rose-200">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
