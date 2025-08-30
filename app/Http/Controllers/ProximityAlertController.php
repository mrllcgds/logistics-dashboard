<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProximityAlertController extends Controller
{
    // Show the form page
    public function form()
    {
        return view('dashboard.form');
    }

    // Handle POST request to Flask API
    public function checkProximity(Request $request)
    {
        $response = Http::post('http://127.0.0.1:5000/check_proximity', [
            'warehouse' => [14.5995, 120.9842], // fixed warehouse location
            'delivery' => [$request->lat, $request->lng],
            'radius'   => $request->radius ?? 250
        ]);

        return view('dashboard.alerts', ['data' => $response->json()]);
    }
}
