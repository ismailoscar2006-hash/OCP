<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        return view('admin.zones.index', [
            'zones' => Zone::query()->with('mapStatus')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.zones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:zones,name'],
            'risk_level' => ['required', 'string', 'max:20'],
        ]);
        Zone::query()->create($data);
        return redirect()->route('admin.zones.index');
    }

    public function edit(Zone $zone)
    {
        return view('admin.zones.edit', compact('zone'));
    }

    public function update(Request $request, Zone $zone)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:zones,name,'.$zone->id],
            'risk_level' => ['required', 'string', 'max:20'],
        ]);
        $zone->update($data);
        return redirect()->route('admin.zones.index');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        return back();
    }
}
