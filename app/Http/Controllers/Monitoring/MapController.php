<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;

class MapController extends Controller
{
    public function __invoke()
    {
        return view('monitoring.map');
    }
}
