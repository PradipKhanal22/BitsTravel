<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Destination;
use App\Http\Requests\StoreHotelRequest;
use App\Services\UploadService;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = Hotel::with('destination');

        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        if ($request->stars) {
            $query->where('stars', $request->stars);
        }

        $hotels = $query->latest()->paginate(15);
        $destinations = Destination::active()->orderBy('name')->get();

        return view('admin.hotels.index', compact('hotels', 'destinations'));
    }

    public function create()
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.hotels.create', compact('destinations'));
    }

    public function store(StoreHotelRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->upload->uploadCompressed($request->file('featured_image'), 'hotels');
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->upload->uploadMultipleCompressed($request->file('gallery'), 'hotels/gallery');
        }

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel created successfully.');
    }

    public function show(Hotel $hotel)
    {
        $hotel->load('destination');
        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel)
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.hotels.edit', compact('hotel', 'destinations'));
    }

    public function update(StoreHotelRequest $request, Hotel $hotel)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $hotel->featured_image
                ? $this->upload->replace($hotel->featured_image, $request->file('featured_image'), 'hotels')
                : $this->upload->uploadCompressed($request->file('featured_image'), 'hotels');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $hotel->gallery ?? [];
            $gallery = array_merge($gallery, $this->upload->uploadMultipleCompressed($request->file('gallery'), 'hotels/gallery'));
            $data['gallery'] = $gallery;
        }

        $hotel->update($data);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel updated successfully.');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel deleted successfully.');
    }
}
