<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Services\UploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function index(Request $request)
    {
        $query = GalleryAlbum::withCount('items');

        if ($request->search) {
            $query->where('title', 'LIKE', "%{$request->search}%");
        }

        $albums = $query->latest()->paginate(15);

        return view('admin.gallery.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'nullable|in:images,videos',
            'cover_image' => 'nullable|image|max:2048',
            'files' => 'nullable|array',
            'files.*' => 'file|max:10240',
        ]);

        $data = $request->only('title', 'description', 'type');
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->upload->uploadCompressed($request->file('cover_image'), 'gallery/covers');
        }

        $album = GalleryAlbum::create($data);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileType = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';
                if ($fileType === 'image') {
                    $filePath = $this->upload->uploadCompressed($file, 'gallery/items');
                } else {
                    $filePath = $file->store('gallery/items', 'public');
                }

                GalleryItem::create([
                    'album_id' => $album->id,
                    'file_path' => $filePath,
                    'file_type' => $fileType,
                ]);
            }
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery album created successfully.');
    }

    public function show(GalleryAlbum $album)
    {
        $album->load('items');
        return view('admin.gallery.show', compact('album'));
    }

    public function edit(GalleryAlbum $album)
    {
        $album->load('items');
        return view('admin.gallery.edit', compact('album'));
    }

    public function update(Request $request, GalleryAlbum $album)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'description');
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $album->cover_image
                ? $this->upload->replace($album->cover_image, $request->file('cover_image'), 'gallery/covers')
                : $this->upload->uploadCompressed($request->file('cover_image'), 'gallery/covers');
        }

        $album->update($data);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileType = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';
                if ($fileType === 'image') {
                    $filePath = $this->upload->uploadCompressed($file, 'gallery/items');
                } else {
                    $filePath = $file->store('gallery/items', 'public');
                }

                GalleryItem::create([
                    'album_id' => $album->id,
                    'file_path' => $filePath,
                    'file_type' => $fileType,
                ]);
            }
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery album updated successfully.');
    }

    public function destroy(GalleryAlbum $album)
    {
        foreach ($album->items as $item) {
            Storage::disk('public')->delete($item->file_path);
        }
        $album->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery album deleted successfully.');
    }

    public function destroyItem(GalleryItem $item)
    {
        Storage::disk('public')->delete($item->file_path);
        $item->delete();

        return redirect()->back()
            ->with('success', 'Gallery item deleted successfully.');
    }
}
