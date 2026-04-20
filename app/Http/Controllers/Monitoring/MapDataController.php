<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use App\Models\Station;
use App\Models\WeatherData;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;

class MapDataController extends Controller
{
    private const EMISSION_INTENSITY_CAP = 120.0;

    public function __invoke(): JsonResponse
    {
        $cfg = config('airsafi_map');

        $zones = Zone::query()
            ->with('mapStatus')
            ->whereIn('name', ['S1', 'S2', 'S3', 'S4'])
            ->get()
            ->sortBy(fn (Zone $z) => (int) substr($z->name, 1))
            ->values()
            ->map(function (Zone $zone) use ($cfg) {
                $geo = $cfg['zones'][$zone->name] ?? ['polygon' => [], 'heat_radius' => 800];
                $ms = $zone->mapStatus;

                return [
                    'name' => $zone->name,
                    'polygon' => $geo['polygon'] ?? [],
                    'heat_radius' => (int) ($geo['heat_radius'] ?? 800),
                    'risk' => $ms?->status_color ?? 'blue',
                    'scenario' => $ms?->scenario ?? '—',
                    'label' => $ms?->label ?? '—',
                ];
            });

        $stations = Station::query()
            ->with('zone')
            ->get()
            ->map(function (Station $s) {
                $m = Measurement::query()
                    ->where('station_id', $s->id)
                    ->latest('measured_at')
                    ->first();

                $val = $m?->value;
                $intensity = $val === null
                    ? 0.12
                    : min(1.0, max(0.08, (float) $val / self::EMISSION_INTENSITY_CAP));

                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'lat' => (float) $s->latitude,
                    'lng' => (float) $s->longitude,
                    'zone' => $s->zone?->name,
                    'emission' => $val !== null ? round((float) $val, 2) : null,
                    'intensity' => round($intensity, 3),
                ];
            });

        $weather = WeatherData::query()->latest('recorded_at')->first();
        $latestMeasurement = Measurement::query()->latest('measured_at')->first();
        $emissionValue = $latestMeasurement !== null ? (float) $latestMeasurement->value : null;

        $ocp = $cfg['ocp_source'] ?? ['lat' => 32.276, 'lng' => -9.248, 'label' => 'OCP Safi'];
        $safi = $cfg['safi_target'] ?? ['lat' => 32.318, 'lng' => -9.228, 'label' => 'Safi'];

        $toSafi = $this->geographicUnitVectorToward(
            [(float) $ocp['lat'], (float) $ocp['lng']],
            [(float) $safi['lat'], (float) $safi['lng']]
        );

        $windDir = strtolower(trim((string) ($weather?->wind_direction ?? 'north')));
        $plumeVec = $this->plumeDirectionFromWind($windDir, $toSafi);
        $pressure = $weather !== null ? (float) $weather->pressure : 1013.0;
        $reach = $this->computeSafiReachProbability(
            $emissionValue,
            $plumeVec,
            $toSafi,
            $pressure,
            self::EMISSION_INTENSITY_CAP
        );

        return response()->json([
            'bounds' => $cfg['bounds'],
            'center' => $cfg['center'],
            'labels' => $cfg['labels'],
            'zones' => $zones,
            'stations' => $stations,
            'ocp_source' => [
                'lat' => (float) $ocp['lat'],
                'lng' => (float) $ocp['lng'],
                'label' => (string) ($ocp['label'] ?? 'OCP Safi'),
            ],
            'safi_target' => [
                'lat' => (float) $safi['lat'],
                'lng' => (float) $safi['lng'],
                'label' => (string) ($safi['label'] ?? 'Safi'),
            ],
            'plume_vector' => [
                'u_lat' => $plumeVec['u_lat'],
                'u_lng' => $plumeVec['u_lng'],
            ],
            'weather' => [
                'wind_direction' => $weather?->wind_direction ?? 'north',
                'wind_speed' => $weather !== null ? (float) $weather->wind_speed : 18.0,
                'pressure' => $pressure,
            ],
            'emission_value' => $emissionValue !== null ? round($emissionValue, 2) : null,
            'emission_cap' => self::EMISSION_INTENSITY_CAP,
            'reach' => $reach,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * @param  array{0: float, 1: float}  $from
     * @param  array{0: float, 1: float}  $to
     * @return array{u_lat: float, u_lng: float}
     */
    private function geographicUnitVectorToward(array $from, array $to): array
    {
        $phi = deg2rad($from[0]);
        $dlat = $to[0] - $from[0];
        $dlng = $to[1] - $from[1];
        $cosLat = max(0.42, cos($phi));
        $uLat = $dlat;
        $uLng = $dlng / $cosLat;
        $len = hypot($uLat, $uLng);
        if ($len < 1e-9) {
            return ['u_lat' => 1.0, 'u_lng' => 0.0];
        }

        return ['u_lat' => $uLat / $len, 'u_lng' => $uLng / $len];
    }

    /**
     * Interprétation métier : vent « north » = transport vers le nord / vers Safi ;
     * « south » ou « west » = éloignement de l’agglomération (faible risque d’atteinte).
     *
     * @param  array{u_lat: float, u_lng: float}  $toSafi
     * @return array{u_lat: float, u_lng: float}
     */
    private function plumeDirectionFromWind(string $wd, array $toSafi): array
    {
        $wd = strtolower(trim(str_replace([' ', '_'], '-', $wd)));

        if (preg_match('/^(north-east|northeast|ne)$/', $wd) || preg_match('/^(north-west|northwest|nw)$/', $wd)) {
            return $toSafi;
        }

        if (preg_match('/^(north|nord|n)$/', $wd)) {
            return $toSafi;
        }

        if (preg_match('/^(south-west|southwest|sw)$/', $wd)) {
            return ['u_lat' => -$toSafi['u_lat'], 'u_lng' => -$toSafi['u_lng']];
        }

        if (preg_match('/^(south-east|southeast|se)$/', $wd)) {
            return $this->normalizeVector([
                'u_lat' => $toSafi['u_lng'] * 0.55,
                'u_lng' => max(0.2, abs($toSafi['u_lat'])) + 0.4,
            ]);
        }

        if (preg_match('/^(south|sud|s)$/', $wd)) {
            return ['u_lat' => -$toSafi['u_lat'], 'u_lng' => -$toSafi['u_lng']];
        }

        if (preg_match('/^(west|ouest|w)$/', $wd)) {
            return $this->normalizeVector(['u_lat' => 0.06, 'u_lng' => -1.0]);
        }

        if (preg_match('/^(east|est|e)$/', $wd)) {
            return $this->normalizeVector([
                'u_lat' => $toSafi['u_lng'] * 0.45,
                'u_lng' => max(0.25, abs($toSafi['u_lat'])) + 0.35,
            ]);
        }

        if (preg_match('/^-?\d+(\.\d+)?$/', $wd)) {
            $deg = (float) $wd;
            $deg = fmod(fmod($deg, 360.0) + 360.0, 360.0);
            $rad = deg2rad($deg);
            $uNorth = cos($rad);
            $uEast = sin($rad);

            return $this->normalizeVector(['u_lat' => $uNorth, 'u_lng' => $uEast / max(0.42, cos(deg2rad(32.3)))]);
        }

        return $toSafi;
    }

    /**
     * @param  array{u_lat: float, u_lng: float}  $v
     * @return array{u_lat: float, u_lng: float}
     */
    private function normalizeVector(array $v): array
    {
        $len = hypot($v['u_lat'], $v['u_lng']);
        if ($len < 1e-9) {
            return ['u_lat' => 0.0, 'u_lng' => 1.0];
        }

        return ['u_lat' => $v['u_lat'] / $len, 'u_lng' => $v['u_lng'] / $len];
    }

    /**
     * @param  array{u_lat: float, u_lng: float}  $plumeVec
     * @param  array{u_lat: float, u_lng: float}  $toSafi
     * @return array{probability: float, level: string, label_fr: string, hint_fr: string}
     */
    private function computeSafiReachProbability(?float $emission, array $plumeVec, array $toSafi, float $pressure, float $cap): array
    {
        $eNorm = $emission !== null
            ? min(1.0, max(0.0, $emission / max(1.0, $cap)))
            : 0.38;

        $dot = $plumeVec['u_lat'] * $toSafi['u_lat'] + $plumeVec['u_lng'] * $toSafi['u_lng'];

        $p = 0.12 + $eNorm * 0.48;
        if ($dot > 0.72) {
            $p += 0.34;
        } elseif ($dot > 0.35) {
            $p += 0.18;
        } elseif ($dot < -0.15) {
            $p -= 0.38;
        }

        if ($pressure >= 1016.0) {
            $p += 0.1;
        } elseif ($pressure <= 1006.0) {
            $p -= 0.12;
        }

        $p = max(0.0, min(1.0, $p));
        $high = $p >= 0.55;

        return [
            'probability' => round($p, 2),
            'level' => $high ? 'high' : 'low',
            'label_fr' => $high
                ? 'Probabilité élevée que le panache atteigne Safi'
                : 'Probabilité faible que le panache atteigne Safi',
            'hint_fr' => 'Basé sur l’émission (dernier relevé), l’alignement du vent avec l’axe industrie → ville, et la pression.',
        ];
    }
}
