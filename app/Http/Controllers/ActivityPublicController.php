<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Destination;
use Illuminate\Http\Request;

class ActivityPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::active()->with('destination');

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        $activities = $query->latest()->paginate(12);
        $destinations = Destination::active()->has('activities')->withCount('activities')->get();

        return view('public.activities', compact('activities', 'destinations'));
    }
}
