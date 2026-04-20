<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pollutant;
use Illuminate\Http\Request;

class PollutantController extends Controller{
    public function index(){
        return view('admin.pollutants.index', [
            'pollutants' => Pollutant::query()->with('threshold')->latest()->get(),
        ]);
    }

    public function create(){
        return redirect()->route('admin.pollutants.index');
    }

    
    public function store(Request $request){
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
        ]);
        Pollutant::query()->create($data);
        return back();
    }

    public function edit(Pollutant $pollutant){
        return view('admin.pollutants.edit', compact('pollutant'));
    }

    public function update(Request $request, Pollutant $pollutant){
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
        ]);
        $pollutant->update($data);
        return redirect()->route('admin.pollutants.index');
    }

    public function destroy(Pollutant $pollutant){
        $pollutant->delete();
        return back();
    }
}
