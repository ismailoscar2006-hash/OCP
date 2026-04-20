<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Zones</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <p class="text-sm text-slate-400">Gestion des zones S1–S4 et état carte associé.</p>
            <a href="{{ route('admin.zones.create') }}" class="btn-primary">Nouvelle zone</a>
        </div>

        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5 text-left text-xs font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Nom</th>
                        <th class="px-5 py-4">Risque</th>
                        <th class="px-5 py-4">Carte</th>
                        <th class="px-5 py-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($zones as $zone)
                        <tr class="transition hover:bg-white/5">
                            <td class="px-5 py-4 font-semibold text-white">{{ $zone->name }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $zone->risk_level }}</td>
                            <td class="px-5 py-4 text-slate-300">
                                <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs">{{ $zone->mapStatus?->color ?? '—' }}</span>
                                <span class="text-slate-500"> / </span>
                                <span class="text-xs uppercase">{{ $zone->mapStatus?->status ?? '—' }}</span>
                            </td>
                            <td class="px-5 py-4 text-end">
                                <a href="{{ route('admin.zones.edit', $zone) }}" class="btn-ghost">Modifier</a>
                                <form action="{{ route('admin.zones.destroy', $zone) }}" method="post" class="inline" onsubmit="return confirm('Supprimer cette zone ?');">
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
