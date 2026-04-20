<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\MapStatus;
use App\Models\Measurement;
use App\Models\User;
use App\Models\WeatherData;
use App\Models\Zone;
use App\Notifications\CriticalAirAlertNotification;

class MonitoringService
{
    public function __construct(private readonly AirDecisionService $decisionService) {}

    public function evaluateAndSync(): array
    {
        $decision = $this->decisionService->evaluate();
        $zone = Zone::query()->firstWhere('name', $decision['scenario']) ?? Zone::query()->first();

        if ($zone) {
            MapStatus::query()->updateOrCreate(
                ['zone_id' => $zone->id],
                [
                    'status_color' => $decision['risk'],
                    'scenario' => $decision['scenario'],
                    'label' => strtoupper($decision['risk']),
                    'updated_for_at' => now(),
                ]
            );
        }

        if ($decision['scenario'] === 'S4' && $zone) {
            $alreadyS4 = Alert::query()
                ->where('status', Alert::STATUS_ACTIVE)
                ->where('scenario', 'S4')
                ->exists();

            if (! $alreadyS4) {
                $message = 'S4 Critical: wind toward Safi with very high emissions and high pressure.';
                $alert = Alert::query()->create([
                    'zone_id' => $zone->id,
                    'level' => 'critical',
                    'message' => $message,
                    'status' => Alert::STATUS_ACTIVE,
                    // Keep compatibility with legacy alerts schema still present in MySQL.
                    'scenario' => 'S4',
                    'risk' => 'red',
                    'severity' => 'critical',
                    'title' => 'S4 Critical Alert',
                    'is_resolved' => false,
                    'alerted_at' => now(),
                ]);

                User::query()
                    ->where('role', User::ROLE_RESPONSIBLE)
                    ->get()
                    ->each(fn (User $user) => $user->notify(new CriticalAirAlertNotification($alert)));
            }
        }

        $latestMeasurement = Measurement::query()->with('pollutant')->latest('measured_at')->first();
        $latestWeather = WeatherData::query()->latest('recorded_at')->first();

        return [
            'decision' => $decision,
            'latestMeasurement' => $latestMeasurement,
            'latestWeather' => $latestWeather,
        ];
    }
}
