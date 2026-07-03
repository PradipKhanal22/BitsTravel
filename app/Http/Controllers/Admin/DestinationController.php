<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Country;
use App\Models\City;
use App\Http\Requests\StoreDestinationRequest;
use App\Services\UploadService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = Destination::with('country');

        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }

        if ($request->country_id) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->featured !== null) {
            $query->where('featured', $request->featured);
        }

        $destinations = $query->latest()->paginate(15);
        $countries = Country::active()->orderBy('name')->get();

        return view('admin.destinations.index', compact('destinations', 'countries'));
    }

    public function create()
    {
        $countries = Country::active()->orderBy('name')->get();
        $cities = City::active()->orderBy('name')->get();
        return view('admin.destinations.create', compact('countries', 'cities'));
    }

    public function store(StoreDestinationRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->upload->uploadCompressed($request->file('image'), 'destinations');
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->upload->uploadMultipleCompressed($request->file('gallery'), 'destinations/gallery');
        }

        Destination::create($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination created successfully.');
    }

    public function show(Destination $destination)
    {
        $destination->load('country', 'city', 'tours', 'packages', 'hotels', 'activities');
        return view('admin.destinations.show', compact('destination'));
    }

    public function edit(Destination $destination)
    {
        $countries = Country::active()->orderBy('name')->get();
        $cities = City::active()->orderBy('name')->get();
        return view('admin.destinations.edit', compact('destination', 'countries', 'cities'));
    }

    public function update(StoreDestinationRequest $request, Destination $destination)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $destination->image
                ? $this->upload->replace($destination->image, $request->file('image'), 'destinations')
                : $this->upload->uploadCompressed($request->file('image'), 'destinations');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $destination->gallery ?? [];
            $gallery = array_merge($gallery, $this->upload->uploadMultipleCompressed($request->file('gallery'), 'destinations/gallery'));
            $data['gallery'] = $gallery;
        }

        $destination->update($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination updated successfully.');
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();
        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination deleted successfully.');
    }
}
