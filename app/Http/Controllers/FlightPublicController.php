<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class FlightPublicController extends Controller
{
    public function index(Request $request)
    {
        return view('public.flights');
    }

    public function results(Request $request)
    {
        $request->validate([
            'from' => 'required|string',
            'to' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $flights = Flight::active()
            ->where('departure_city', 'LIKE', "%{$request->from}%")
            ->where('arrival_city', 'LIKE', "%{$request->to}%")
            ->where('departure_time', '>=', $request->date)
            ->orderBy('departure_time')
            ->paginate(12);

        return view('public.flights.results', compact('flights'));
    }
}
