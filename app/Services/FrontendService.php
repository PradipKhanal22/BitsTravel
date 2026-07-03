<?php

namespace App\Services;

use App\Models\Tour;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Activity;
use App\Models\Blog;

class FrontendService
{
    public function getHomepageData(): array
    {
        return [
            'hero_slides' => \App\Models\HeroSlide::active()->ordered()->get(),
            'popular_destinations' => Destination::active()->featured()->with('country')->withCount('tours')->limit(8)->get(),
            'featured_tours' => Tour::active()->featured()->with(['category', 'destination'])->limit(6)->get(),
            'featured_packages' => Package::active()->featured()->with('destination')->limit(4)->get(),
            'testimonials' => \App\Models\Testimonial::active()->featured()->limit(6)->get(),
            'latest_blogs' => Blog::active()->published()->with(['category', 'author'])->latest('published_at')->limit(3)->get(),
            'stats' => [
                'tours' => Tour::active()->count(),
                'destinations' => Destination::active()->count(),
                'happy_customers' => 15000,
                'years_experience' => 12,
            ],
        ];
    }
}
