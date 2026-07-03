<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\Destination;
use App\Http\Requests\StoreTourRequest;
use App\Services\UploadService;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function __construct(protected UploadService $upload) {}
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

        foreach (['itinerary', 'includes', 'excludes'] as $field) {
            if (!empty($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_filter(array_map('trim', explode("\n", $data[$field])));
            }
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->upload->uploadCompressed($request->file('featured_image'), 'tours');
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->upload->uploadMultipleCompressed($request->file('gallery'), 'tours/gallery');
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

        foreach (['itinerary', 'includes', 'excludes'] as $field) {
            if (!empty($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_filter(array_map('trim', explode("\n", $data[$field])));
            }
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $tour->featured_image
                ? $this->upload->replace($tour->featured_image, $request->file('featured_image'), 'tours')
                : $this->upload->uploadCompressed($request->file('featured_image'), 'tours');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $tour->gallery ?? [];
            $gallery = array_merge($gallery, $this->upload->uploadMultipleCompressed($request->file('gallery'), 'tours/gallery'));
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

    public function toggleFeatured(Tour $tour)
    {
        $tour->update([
            'featured' => ! $tour->featured,
        ]);

        return back()->with('success', 'Tour featured status updated successfully.');
    }
}
