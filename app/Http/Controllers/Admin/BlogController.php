<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Http\Requests\StoreBlogRequest;
use App\Services\UploadService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = Blog::with(['category', 'author']);

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $blogs = $query->latest()->paginate(15);
        $categories = BlogCategory::active()->orderBy('name')->get();

        return view('admin.blogs.index', compact('blogs', 'categories'));
    }

    public function create()
    {
        $categories = BlogCategory::active()->orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        return view('admin.blogs.create', compact('categories', 'authors'));
    }

    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();
        $data['author_id'] = auth()->id();

        if (!empty($data['tags'])) {
            $data['tags'] = array_map('trim', explode(',', $data['tags']));
        } else {
            $data['tags'] = [];
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->upload->uploadCompressed($request->file('featured_image'), 'blogs');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function show(Blog $blog)
    {
        $blog->load(['category', 'author']);
        return view('admin.blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::active()->orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        return view('admin.blogs.edit', compact('blog', 'categories', 'authors'));
    }

    public function update(StoreBlogRequest $request, Blog $blog)
    {
        $data = $request->validated();

        if (!empty($data['tags'])) {
            $data['tags'] = array_map('trim', explode(',', $data['tags']));
        } else {
            $data['tags'] = [];
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $blog->featured_image
                ? $this->upload->replace($blog->featured_image, $request->file('featured_image'), 'blogs')
                : $this->upload->uploadCompressed($request->file('featured_image'), 'blogs');
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }
}
