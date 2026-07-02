<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\Destination;
use App\Http\Requests\StoreTourRequest;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $query = Tour::with(['category', 'destination']);

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        if ($request->featured !== null) {
            $query->where('featured', $request->featured);
        }

        $tours = $query->latest()->paginate(15);
        $categories = TourCategory::active()->orderBy('name')->get();
        $destinations = Destination::active()->orderBy('name')->get();

        return view('admin.tours.index', compact('tours', 'categories', 'destinations'));
    }

    public function create()
    {
        $categories = TourCategory::active()->orderBy('name')->get();
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.tours.create', compact('categories', 'destinations'));
    }

    public function store(StoreTourRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('tours/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        Tour::create($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour created successfully.');
    }

    public function show(Tour $tour)
    {
        $tour->load(['category', 'destination', 'reviews.customer', 'bookings.customer']);
        return view('admin.tours.show', compact('tour'));
    }

    public function edit(Tour $tour)
    {
        $categories = TourCategory::active()->orderBy('name')->get();
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.tours.edit', compact('tour', 'categories', 'destinations'));
    }

    public function update(StoreTourRequest $request, Tour $tour)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $tour->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('tours/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        $tour->update($data);

        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour updated successfully.');
    }

    public function destroy(Tour $tour)
    {
        $tour->delete();
        return redirect()->route('admin.tours.index')
            ->with('success', 'Tour deleted successfully.');
    }
}
