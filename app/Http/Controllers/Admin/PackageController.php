<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination;
use App\Http\Requests\StorePackageRequest;
use App\Services\UploadService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = Package::with('destination');

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        if ($request->featured !== null) {
            $query->where('featured', $request->featured);
        }

        $packages = $query->latest()->paginate(15);
        $destinations = Destination::active()->orderBy('name')->get();

        return view('admin.packages.index', compact('packages', 'destinations'));
    }

    public function create()
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.packages.create', compact('destinations'));
    }

    public function store(StorePackageRequest $request)
    {
        $data = $request->validated();

        foreach (['itinerary', 'includes', 'excludes'] as $field) {
            if (!empty($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_filter(array_map('trim', explode("\n", $data[$field])));
            }
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->upload->uploadCompressed($request->file('image'), 'packages');
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->upload->uploadMultipleCompressed($request->file('gallery'), 'packages/gallery');
        }

        Package::create($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(Package $package)
    {
        $package->load(['destination', 'reviews.customer', 'bookings.customer']);
        return view('admin.packages.show', compact('package'));
    }

    public function edit(Package $package)
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    public function update(StorePackageRequest $request, Package $package)
    {
        $data = $request->validated();

        foreach (['itinerary', 'includes', 'excludes'] as $field) {
            if (!empty($data[$field]) && is_string($data[$field])) {
                $data[$field] = array_filter(array_map('trim', explode("\n", $data[$field])));
            }
        }

        if ($request->hasFile('image')) {
            $data['image'] = $package->image
                ? $this->upload->replace($package->image, $request->file('image'), 'packages')
                : $this->upload->uploadCompressed($request->file('image'), 'packages');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $package->gallery ?? [];
            $gallery = array_merge($gallery, $this->upload->uploadMultipleCompressed($request->file('gallery'), 'packages/gallery'));
            $data['gallery'] = $gallery;
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }

    public function toggleFeatured(Package $package)
    {
        $package->update([
            'featured' => ! $package->featured,
        ]);

        return back()->with('success', 'Package featured status updated successfully.');
    }
}
