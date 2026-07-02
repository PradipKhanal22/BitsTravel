<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination;
use App\Http\Requests\StorePackageRequest;
use Illuminate\Http\Request;

class PackageController extends Controller
{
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

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('packages/gallery', 'public');
            }
            $data['gallery'] = $gallery;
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

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        if ($request->hasFile('gallery')) {
            $gallery = $package->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('packages/gallery', 'public');
            }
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
}
