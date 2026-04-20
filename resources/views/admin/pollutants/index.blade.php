<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Polluants</h2>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.pollutants.store') }}" class="glass-card flex flex-wrap items-end gap-4 rounded-2xl p-6">
            @csrf
            <div class="min-w-[10rem] flex-1">
                <label class="form-label" for="name">Nom</label>
                <input id="name" name="name" class="form-input" placeholder="CO₂" required maxlength="100" value="{{ old('name') }}" />
            </div>
            <div class="w-32">
                <label class="form-label" for="unit">Unité</label>
                <input id="unit" name="unit" class="form-input" placeholder="ppm" required maxlength="20" value="{{ old('unit') }}" />
            </div>
            <button type="submit" class="btn-primary">Ajouter</button>
        </form>

        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5 text-left text-xs font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Nom</th>
                        <th class="px-5 py-4">Unité</th>
                        <th class="px-5 py-4">Seuil max</th>
                        <th class="px-5 py-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($pollutants as $p)
                        <tr class="transition hover:bg-white/5">
                            <td class="px-5 py-4 font-semibold text-white">{{ $p->name }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $p->unit }}</td>
                            <td class="px-5 py-4 font-mono text-slate-400">{{ $p->threshold?->max_value ?? '—' }}</td>
                            <td class="px-5 py-4 text-end">
                                <a href="{{ route('admin.pollutants.edit', $p) }}" class="btn-ghost">Modifier</a>
                                <form action="{{ route('admin.pollutants.destroy', $p) }}" method="post" class="inline" onsubmit="return confirm('Supprimer ce polluant ?');">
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
        <p class="text-xs text-slate-500">Les seuils se gèrent dans la section Seuils (un seuil par polluant).</p>
    </div>
</x-app-layout>
