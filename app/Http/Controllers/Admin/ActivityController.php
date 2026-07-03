<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Destination;
use App\Services\UploadService;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = Activity::with('destination');

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        if ($request->destination_id) {
            $query->where('destination_id', $request->destination_id);
        }

        $activities = $query->latest()->paginate(15);
        $destinations = Destination::active()->orderBy('name')->get();

        return view('admin.activities.index', compact('activities', 'destinations'));
    }

    public function create()
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.activities.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'featured' => 'boolean',
            'status' => 'boolean',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $this->upload->uploadCompressed($request->file('image'), 'activities');
        }

        Activity::create($data);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity created successfully.');
    }

    public function show(Activity $activity)
    {
        $activity->load('destination', 'bookings.customer');
        return view('admin.activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        $destinations = Destination::active()->orderBy('name')->get();
        return view('admin.activities.edit', compact('activity', 'destinations'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'featured' => 'boolean',
            'status' => 'boolean',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $activity->image
                ? $this->upload->replace($activity->image, $request->file('image'), 'activities')
                : $this->upload->uploadCompressed($request->file('image'), 'activities');
        }

        $activity->update($data);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('admin.activities.index')
            ->with('success', 'Activity deleted successfully.');
    }
}
