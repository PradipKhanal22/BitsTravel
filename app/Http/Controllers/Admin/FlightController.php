<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Http\Requests\StoreFlightRequest;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('airline', 'LIKE', "%{$request->search}%")
                  ->orWhere('departure_city', 'LIKE', "%{$request->search}%")
                  ->orWhere('arrival_city', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->class_type) {
            $query->where('class_type', $request->class_type);
        }

        $flights = $query->latest()->paginate(15);

        return view('admin.flights.index', compact('flights'));
    }

    public function create()
    {
        return view('admin.flights.create');
    }

    public function store(StoreFlightRequest $request)
    {
        Flight::create($request->validated());

        return redirect()->route('admin.flights.index')
            ->with('success', 'Flight created successfully.');
    }

    public function show(Flight $flight)
    {
        $flight->load('bookings.customer');
        return view('admin.flights.show', compact('flight'));
    }

    public function edit(Flight $flight)
    {
        return view('admin.flights.edit', compact('flight'));
    }

    public function update(StoreFlightRequest $request, Flight $flight)
    {
        $flight->update($request->validated());

        return redirect()->route('admin.flights.index')
            ->with('success', 'Flight updated successfully.');
    }

    public function destroy(Flight $flight)
    {
        $flight->delete();
        return redirect()->route('admin.flights.index')
            ->with('success', 'Flight deleted successfully.');
    }
}
