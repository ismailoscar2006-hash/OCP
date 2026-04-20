<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use App\Models\Pollutant;
use App\Models\Station;
use Illuminate\Http\Request;

class MeasurementController extends Controller{
    public function index(){
        return view('admin.measurements.index', [
            'measurements' => Measurement::query()->with(['station', 'pollutant'])->latest('measured_at')->take(30)->get(),
            'stations' => Station::query()->orderBy('name')->get(),
            'pollutants' => Pollutant::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'station_id' => ['required', 'exists:stations,id'],
            'pollutant_id' => ['required', 'exists:pollutants,id'],
            'value' => ['required', 'numeric'],
            'measured_at' => ['required', 'date'],
        ]);
        Measurement::query()->create($data);
        return back();
    }
}
