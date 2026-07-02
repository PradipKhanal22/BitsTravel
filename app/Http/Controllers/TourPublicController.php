<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\Destination;
use App\Services\SearchService;
use Illuminate\Http\Request;

class TourPublicController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'search', 'destination_id', 'category_id',
            'min_price', 'max_price', 'duration', 'difficulty', 'sort'
        ]);

        $tours = $this->searchService->searchTours($filters);
        $categories = TourCategory::active()->withCount('tours')->ordered()->get();
        $destinations = Destination::active()->withCount('tours')->orderBy('name')->get();

        return view('public.tours.index', compact('tours', 'categories', 'destinations'));
    }

    public function show(string $slug)
    {
        $tour = Tour::active()
            ->where('slug', $slug)
            ->with(['category', 'destination.country', 'reviews' => function ($q) {
                $q->approved()->with('customer')->latest();
            }])
            ->firstOrFail();

        $relatedTours = Tour::active()
            ->where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->with(['category', 'destination'])
            ->limit(3)
            ->get();

        return view('public.tours.show', compact('tour', 'relatedTours'));
    }
}
