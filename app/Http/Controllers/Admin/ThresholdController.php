<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pollutant;
use App\Models\Threshold;
use Illuminate\Http\Request;

class ThresholdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.thresholds.index', [
            'thresholds' => Threshold::query()->with('pollutant')->latest()->get(),
            'pollutants' => Pollutant::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('admin.thresholds.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'pollutant_id' => ['required', 'exists:pollutants,id'],
            'max_value' => ['required', 'numeric', 'min:0'],
        ]);
        Threshold::query()->updateOrCreate(['pollutant_id' => $data['pollutant_id']], $data);
        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Threshold $threshold)
    {
        return view('admin.thresholds.edit', ['threshold' => $threshold, 'pollutants' => Pollutant::query()->orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Threshold $threshold)
    {
        $data = $request->validate([
            'pollutant_id' => ['required', 'exists:pollutants,id'],
            'max_value' => ['required', 'numeric', 'min:0'],
        ]);
        $threshold->update($data);
        return redirect()->route('admin.thresholds.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Threshold $threshold)
    {
        $threshold->delete();
        return back();
    }
}
