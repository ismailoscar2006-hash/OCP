<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\MapStatus;
use App\Models\Measurement;
use App\Models\Pollutant;
use App\Models\Station;
use App\Models\WeatherData;
use App\Models\Zone;
use Carbon\Carbon;

class AdminDashboardController extends Controller{
    public function __invoke(){
        $start = Carbon::today();
        return view('admin.dashboard', [
            'zonesCount' => Zone::query()->count(),
            'stationsCount' => Station::query()->count(),
            'pollutantsCount' => Pollutant::query()->count(),
            'measurementsCount' => Measurement::query()->count(),
            'weatherRowsCount' => WeatherData::query()->count(),
            'activeAlertsCount' => Alert::query()->where('status', Alert::STATUS_ACTIVE)->count(),
            'criticalMapZones' => MapStatus::query()->where('status_color', 'red')->count(),
            'measurementsToday' => Measurement::query()->whereDate('measured_at', '>=', $start)->count(),
        ]);
    }
}
