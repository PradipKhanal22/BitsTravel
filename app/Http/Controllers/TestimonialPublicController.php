<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;

class TestimonialPublicController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::active()->latest()->paginate(12);
        return view('public.testimonials', compact('testimonials'));
    }
}
