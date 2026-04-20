<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\MapStatus;
use App\Services\MonitoringService;

class DashboardController extends Controller
{
    public function __invoke(MonitoringService $monitoringService)
    {
        $state = $monitoringService->evaluateAndSync();

        return view('monitoring.dashboard', [
            'decision' => $state['decision'],
            'latestMeasurement' => $state['latestMeasurement'],
            'latestWeather' => $state['latestWeather'],
            'alerts' => Alert::query()
                ->with('zone')
                ->where('status', Alert::STATUS_ACTIVE)
                ->latest()
                ->take(12)
                ->get(),
            'mapStatuses' => MapStatus::query()->with('zone')->get(),
        ]);
    }
}
