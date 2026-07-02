<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use Illuminate\Http\Request;

class GalleryPublicController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::active()->withCount('items')->latest()->get();
        return view('public.gallery.index', compact('albums'));
    }
}
