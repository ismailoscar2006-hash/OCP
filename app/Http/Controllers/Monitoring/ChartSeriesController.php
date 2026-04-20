<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use App\Models\WeatherData;

class ChartSeriesController extends Controller
{
    public function __invoke()
    {
        $measurements = Measurement::query()
            ->latest('measured_at')
            ->take(30)
            ->get(['value', 'measured_at'])
            ->reverse()
            ->values();

        $latestPressure = WeatherData::query()->latest('recorded_at')->value('pressure');

        $labels = $measurements->map(fn ($m) => $m->measured_at?->format('d/m H:i') ?? '—');
        $emissions = $measurements->map(fn ($m) => round((float) $m->value, 2));
        $pressure = $measurements->map(fn () => $latestPressure !== null ? round((float) $latestPressure, 2) : null);

        return response()->json([
            'labels' => $labels,
            'emissions' => $emissions,
            'pressure' => $pressure,
        ]);
    }
}
