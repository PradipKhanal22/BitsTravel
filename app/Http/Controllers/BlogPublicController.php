<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::active()->published()->with(['category', 'author']);

        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                  ->orWhere('content', 'LIKE', "%{$request->search}%");
            });
        }

        $blogs = $query->latest('published_at')->paginate(9);
        $categories = BlogCategory::active()->withCount('blogs')->get();

        return view('public.blog.index', compact('blogs', 'categories'));
    }

    public function show(string $slug)
    {
        $blog = Blog::active()
            ->published()
            ->where('slug', $slug)
            ->with(['category', 'author'])
            ->firstOrFail();

        $blog->increment('views_count');

        $relatedBlogs = Blog::active()
            ->published()
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->with('category')
            ->limit(3)
            ->latest('published_at')
            ->get();

        $categories = BlogCategory::active()->withCount('blogs')->get();

        return view('public.blog.show', compact('blog', 'relatedBlogs', 'categories'));
    }
}
