<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Country;
use Illuminate\Http\Request;

class DestinationPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::active()->with('country');

        if ($request->country_id) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        $destinations = $query->latest()->paginate(12);
        $countries = Country::active()->has('destinations')->withCount('destinations')->get();

        return view('public.destinations.index', compact('destinations', 'countries'));
    }

    public function show(string $slug)
    {
        $destination = Destination::active()
            ->where('slug', $slug)
            ->with(['country', 'city', 'tours' => function ($q) {
                $q->active()->limit(6);
            }, 'packages' => function ($q) {
                $q->active()->limit(4);
            }, 'hotels' => function ($q) {
                $q->active()->limit(4);
            }, 'activities' => function ($q) {
                $q->active()->limit(6);
            }])
            ->firstOrFail();

        $relatedDestinations = Destination::active()
            ->where('country_id', $destination->country_id)
            ->where('id', '!=', $destination->id)
            ->with('country')
            ->limit(3)
            ->get();

        return view('public.destinations.show', compact('destination', 'relatedDestinations'));
    }
}
