<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourCategory;
use App\Services\UploadService;
use Illuminate\Http\Request;

class TourCategoryController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index()
    {
        $categories = TourCategory::withCount('tours')->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $this->upload->uploadCompressed($request->file('image'), 'tourcategories');
        }

        TourCategory::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(TourCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, TourCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $data = $request->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $category->image
                ? $this->upload->replace($category->image, $request->file('image'), 'tourcategories')
                : $this->upload->uploadCompressed($request->file('image'), 'tourcategories');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(TourCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
