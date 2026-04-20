<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Measurement;
use App\Models\WeatherData;
use App\Services\AirDecisionService;
use Illuminate\Http\JsonResponse;

class LiveStateController extends Controller
{
    public function __invoke(AirDecisionService $decisionService): JsonResponse
    {
        $decision = $decisionService->evaluate();
        $measurement = Measurement::query()->with(['pollutant', 'station'])->latest('measured_at')->first();
        $weather = WeatherData::query()->latest('recorded_at')->first();

        return response()->json([
            'decision' => $decision,
            'measurement' => $measurement ? [
                'value' => $measurement->value,
                'unit' => $measurement->pollutant?->unit,
                'pollutant' => $measurement->pollutant?->name,
                'measured_at' => $measurement->measured_at?->toIso8601String(),
            ] : null,
            'weather' => $weather ? [
                'wind_direction' => $weather->wind_direction,
                'wind_speed' => $weather->wind_speed,
                'pressure' => $weather->pressure,
                'recorded_at' => $weather->recorded_at?->toIso8601String(),
            ] : null,
            'alerts_active' => Alert::query()->where('status', Alert::STATUS_ACTIVE)->count(),
            'updated_at' => now()->toIso8601String(),
        ]);
    }
}
