<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Météo</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.weather.store') }}" class="glass-card grid gap-4 rounded-2xl p-6 md:grid-cols-6">
            @csrf
            <div>
                <label class="form-label" for="wind_direction">Direction du vent</label>
                <input id="wind_direction" name="wind_direction" class="form-input" placeholder="north" required maxlength="30" value="{{ old('wind_direction') }}" />
            </div>
            <div>
                <label class="form-label" for="wind_speed">Vitesse</label>
                <input id="wind_speed" name="wind_speed" type="text" inputmode="decimal" class="form-input" placeholder="22" required value="{{ old('wind_speed') }}" />
            </div>
            <div>
                <label class="form-label" for="pressure">Pression (hPa)</label>
                <input id="pressure" name="pressure" type="text" inputmode="decimal" class="form-input" placeholder="1021" required value="{{ old('pressure') }}" />
            </div>
            <div>
                <label class="form-label" for="temperature">Température (°C)</label>
                <input id="temperature" name="temperature" type="text" inputmode="decimal" class="form-input" placeholder="24" required value="{{ old('temperature') }}" />
            </div>
            <div class="md:col-span-2">
                <label class="form-label" for="recorded_at">Date / heure</label>
                <input id="recorded_at" name="recorded_at" type="datetime-local" class="form-input" required value="{{ old('recorded_at') }}" />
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
                        <th class="px-5 py-4">Vent</th>
                        <th class="px-5 py-4">Vitesse</th>
                        <th class="px-5 py-4">Pression</th>
                        <th class="px-5 py-4">Temp.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($weatherData as $w)
                        <tr class="transition hover:bg-white/5">
                            <td class="px-5 py-4 text-slate-400">{{ $w->recorded_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 capitalize text-white">{{ $w->wind_direction }}</td>
                            <td class="px-5 py-4 text-slate-300">{{ $w->wind_speed }} m/s</td>
                            <td class="px-5 py-4 text-slate-300">{{ $w->pressure }} hPa</td>
                            <td class="px-5 py-4 text-slate-300">{{ $w->temperature }} °C</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-slate-500">Les 30 derniers relevés sont affichés. Utilisez <code class="text-violet-300">north</code>, <code class="text-violet-300">west</code>, etc. pour le moteur de décision.</p>
    </div>
</x-app-layout>
