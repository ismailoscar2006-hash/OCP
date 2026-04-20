<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeatherData;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.weather.index', [
            'weatherData' => WeatherData::query()->latest('recorded_at')->take(30)->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'wind_direction' => ['required', 'string', 'max:30'],
            'wind_speed' => ['required', 'numeric'],
            'pressure' => ['required', 'numeric'],
            'temperature' => ['required', 'numeric'],
            'recorded_at' => ['required', 'date'],
        ]);
        WeatherData::query()->create($data);
        return back();
    }
}
