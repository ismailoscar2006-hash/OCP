<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model
{
    use HasFactory;

    protected $table = 'weather_data';

    protected $fillable = ['wind_direction', 'wind_speed', 'pressure', 'temperature', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'wind_speed' => 'float',
            'pressure' => 'float',
            'temperature' => 'float',
        ];
    }
}
