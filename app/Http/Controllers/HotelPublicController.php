<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Destination;
use Illuminate\Http\Request;

class HotelPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::active()->with('destination');

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        if ($request->stars) {
            $query->where('stars', $request->stars);
        }

        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        $hotels = $query->latest()->paginate(12);
        $destinations = Destination::active()->has('hotels')->withCount('hotels')->get();

        return view('public.hotels', compact('hotels', 'destinations'));
    }

    public function show(string $slug)
    {
        $hotel = Hotel::active()
            ->where('slug', $slug)
            ->with(['destination.country', 'reviews.user'])
            ->firstOrFail();

        return view('public.hotels.show', compact('hotel'));
    }
}
