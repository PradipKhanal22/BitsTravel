<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Destination;
use App\Services\SearchService;
use Illuminate\Http\Request;

class PackagePublicController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'search', 'destination_id', 'min_price', 'max_price', 'duration'
        ]);

        $packages = $this->searchService->searchPackages($filters);
        $destinations = Destination::active()->withCount('packages')->orderBy('name')->get();

        return view('public.packages.index', compact('packages', 'destinations'));
    }

    public function show(string $slug)
    {
        $package = Package::active()
            ->where('slug', $slug)
            ->with(['destination.country', 'reviews' => function ($q) {
                $q->approved()->with('customer')->latest();
            }])
            ->firstOrFail();

        $relatedPackages = Package::active()
            ->where('destination_id', $package->destination_id)
            ->where('id', '!=', $package->id)
            ->with('destination')
            ->limit(3)
            ->get();

        return view('public.packages.show', compact('package', 'relatedPackages'));
    }
}
