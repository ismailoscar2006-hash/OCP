<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller{
    public function index(){
        return view('admin.alerts.index', [
            'alerts' => Alert::query()->with('zone')->latest()->get(),
        ]);
    }

    public function update(Request $request, Alert $alert){
        $alert->update(['status' => $request->input('status', Alert::STATUS_RESOLVED)]);
        return back();
    }
}
