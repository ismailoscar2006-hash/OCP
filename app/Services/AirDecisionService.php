<?php

namespace App\Services;

use App\Models\Measurement;
use App\Models\WeatherData;

class AirDecisionService
{
    public function evaluate(): array
    {
        $latestMeasurement = Measurement::query()->latest('measured_at')->first();
        $latestWeather = WeatherData::query()->latest('recorded_at')->first();

        $emissionValue = $latestMeasurement?->value;
        $windDirection = strtolower((string) $latestWeather?->wind_direction);
        $pressure = $latestWeather?->pressure;

        if ($emissionValue === null || $windDirection === '' || $pressure === null) {
            return $this->result('NO_DATA', 'blue', 'Awaiting data', 'No enough data to evaluate scenario.');
        }

        $emissionState = $this->classifyEmission((float) $emissionValue);
        $pressureState = $this->classifyPressure((float) $pressure);
        $windState = $this->classifyWind($windDirection);

        if ($windState === 'toward_safi' && $emissionState === 'very_high' && $pressureState === 'high') {
            return $this->result('S4', 'red', 'STOP production', 'Critical risk detected.');
        }

        if ($windState === 'partial_toward_safi' && $emissionState === 'high' && $pressureState === 'medium') {
            return $this->result('S3', 'orange', 'Reduce production', 'Pre-alert conditions detected.');
        }

        if ($windState === 'not_toward_safi' && $emissionState === 'moderate') {
            return $this->result('S2', 'yellow', 'Continue with monitoring', 'Stable with moderate emissions.');
        }

        if ($windState === 'west' && $emissionState === 'low' && $pressureState === 'normal') {
            return $this->result('S1', 'green', 'Production normale (100%)', 'Optimal conditions.');
        }

        return $this->result('S2', 'yellow', 'Continue with monitoring', 'Stable by default scenario.');
    }

    private function classifyEmission(float $value): string
    {
        return match (true) {
            $value >= 80 => 'very_high',
            $value >= 60 => 'high',
            $value >= 30 => 'moderate',
            default => 'low',
        };
    }

    private function classifyPressure(float $value): string
    {
        return match (true) {
            $value >= 1020 => 'high',
            $value >= 1013 => 'medium',
            default => 'normal',
        };
    }

    private function classifyWind(string $windDirection): string
    {
        return match ($windDirection) {
            'north' => 'toward_safi',
            'west' => 'west',
            'north-east', 'northeast', 'north-west', 'northwest', 'east' => 'partial_toward_safi',
            default => 'not_toward_safi',
        };
    }

    private function result(string $scenario, string $risk, string $decision, string $explanation): array
    {
        return compact('scenario', 'risk', 'decision', 'explanation');
    }
}
