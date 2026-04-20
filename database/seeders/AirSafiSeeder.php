<?php

namespace Database\Seeders;

use App\Models\MapStatus;
use App\Models\Measurement;
use App\Models\Pollutant;
use App\Models\Station;
use App\Models\Threshold;
use App\Models\User;
use App\Models\WeatherData;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AirSafiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'responsible@airsafi.ma'],
            ['name' => 'Responsible AirSafi', 'password' => Hash::make('password'), 'role' => User::ROLE_RESPONSIBLE]
        );

        User::query()->firstOrCreate(
            ['email' => 'user@airsafi.ma'],
            ['name' => 'User AirSafi', 'password' => Hash::make('password'), 'role' => 'user']
        );

        foreach (['S1', 'S2', 'S3', 'S4'] as $scenario) {
            $zone = Zone::query()->firstOrCreate(['name' => $scenario], ['risk_level' => 'low']);
            MapStatus::query()->updateOrCreate(
                ['zone_id' => $zone->id],
                [
                    'status_color' => 'blue',
                    'scenario' => 'NO_DATA',
                    'label' => 'NO DATA',
                    'updated_for_at' => now(),
                ]
            );
        }

        $pollutants = collect([
            ['name' => 'CO2', 'unit' => 'ppm', 'max_value' => 75],
            ['name' => 'SO2', 'unit' => 'ug/m3', 'max_value' => 60],
            ['name' => 'NO2', 'unit' => 'ug/m3', 'max_value' => 55],
        ])->map(function (array $item) {
            $pollutant = Pollutant::query()->firstOrCreate(['name' => $item['name']], ['unit' => $item['unit']]);
            Threshold::query()->updateOrCreate(
                ['pollutant_id' => $pollutant->id],
                ['max_value' => $item['max_value']]
            );
            return $pollutant;
        });

        $station = Station::query()->firstOrCreate(
            ['name' => 'Station OCP Central'],
            ['zone_id' => Zone::query()->firstWhere('name', 'S4')->id, 'latitude' => 32.3100, 'longitude' => -9.2400]
        );

        WeatherData::query()->create([
            'wind_direction' => 'north',
            'wind_speed' => 22,
            'pressure' => 1021,
            'temperature' => 24,
            'recorded_at' => now(),
        ]);

        foreach ($pollutants as $index => $pollutant) {
            Measurement::query()->create([
                'station_id' => $station->id,
                'pollutant_id' => $pollutant->id,
                'value' => 50 + ($index * 15),
                'measured_at' => now()->subMinutes(10 - ($index * 2)),
            ]);
        }

        if (Measurement::query()->count() < 45) {
            $primaryPollutant = $pollutants->first();
            for ($h = 1; $h <= 36; $h++) {
                Measurement::query()->create([
                    'station_id' => $station->id,
                    'pollutant_id' => $primaryPollutant->id,
                    'value' => round(35 + (sin($h / 3) * 12) + ($h % 5), 1),
                    'measured_at' => now()->subHours($h),
                ]);
            }
        }

        if (WeatherData::query()->count() < 30) {
            for ($h = 0; $h < 24; $h++) {
                WeatherData::query()->create([
                    'wind_direction' => $h % 6 === 0 ? 'north' : 'west',
                    'wind_speed' => 15 + ($h % 8),
                    'pressure' => 1010 + ($h % 5),
                    'temperature' => 20 + ($h % 4),
                    'recorded_at' => now()->subHours($h),
                ]);
            }
        }
    }
}
