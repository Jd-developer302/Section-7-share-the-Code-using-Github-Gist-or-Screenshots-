<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Show passenger form and calculate required vehicles.
     */
    public function index(Request $request)
    {
        $passengers = $request->input('passengers');

        $vehicles = null;
        if ($passengers !== null && $passengers !== '') {
            $count = (int) $passengers;
            $vehicles = CalculateVehicles($count);
        }

        return view('vehicles', [
            'passengers' => $passengers,
            'vehicles' => $vehicles,
        ]);
    }
}

