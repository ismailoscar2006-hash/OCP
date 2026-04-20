<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Monitoring\ChartSeriesController;
use App\Http\Controllers\Monitoring\MapDataController;
use App\Models\Alert;
use App\Services\MonitoringService;
use Illuminate\Http\JsonResponse;

/**
 * Agrégat pour rafraîchissement périodique (carte, scénario, alertes, graphique).
 */
class LatestDataController extends Controller
{
    public function __invoke(
        MonitoringService $monitoring,
        MapDataController $mapData,
        ChartSeriesController $chartSeries,
    ): JsonResponse {
        $state = $monitoring->evaluateAndSync();

        $mapPayload = json_decode($mapData()->getContent(), true) ?? [];
        $chartPayload = json_decode($chartSeries()->getContent(), true) ?? [];

        $decision = $state['decision'];
        $measurement = $state['latestMeasurement'];
        $weather = $state['latestWeather'];

        $emissionValue = $measurement?->value !== null ? (float) $measurement->value : null;

        $alerts = Alert::query()
            ->where('status', Alert::STATUS_ACTIVE)
            ->latest()
            ->limit(30)
            ->get(['id', 'level', 'message', 'scenario', 'status']);

        return response()->json([
            'scenario' => $decision['scenario'] ?? null,
            'risk' => $decision['risk'] ?? null,
            'decision' => $decision['decision'] ?? null,
            'explanation' => $decision['explanation'] ?? null,
            'emission_value' => $emissionValue !== null ? round($emissionValue, 2) : null,
            'emission' => $emissionValue !== null ? round($emissionValue, 2) : null,
            'wind_direction' => $weather?->wind_direction,
            'wind_speed' => $weather !== null ? (float) $weather->wind_speed : null,
            'pressure' => $weather !== null ? (float) $weather->pressure : null,
            'measurement' => $measurement ? [
                'value' => $measurement->value,
                'unit' => $measurement->pollutant?->unit,
                'pollutant' => $measurement->pollutant?->name,
                'measured_at' => $measurement->measured_at?->toIso8601String(),
            ] : null,
            'weather' => $weather ? [
                'wind_direction' => $weather->wind_direction,
                'wind_speed' => (float) $weather->wind_speed,
                'pressure' => (float) $weather->pressure,
                'recorded_at' => $weather->recorded_at?->toIso8601String(),
            ] : null,
            'decision_block' => $decision,
            'map' => $mapPayload,
            'chart' => $chartPayload,
            'alerts' => $alerts->map(fn (Alert $a) => [
                'id' => $a->id,
                'level' => $a->level,
                'message' => $a->message,
                'scenario' => $a->scenario,
            ])->values(),
            'alerts_active_count' => $alerts->count(),
            'updated_at' => now()->toIso8601String(),
        ]);
    }
}
