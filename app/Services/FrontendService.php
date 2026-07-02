<?php

namespace App\Services;

use App\Models\Tour;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Activity;
use App\Models\Blog;
use Illuminate\Support\Facades\Cache;

class FrontendService
{
    public function getHomepageData(): array
    {
        return Cache::remember('homepage_data', 3600, function () {
            return [
                'hero_slides' => \App\Models\HeroSlide::active()->ordered()->get(),
                'popular_destinations' => Destination::active()->featured()->with('country')->limit(8)->get(),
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
        });
    }

    public function getPopularDestinations(int $limit = 8)
    {
        return Cache::remember("popular_destinations_{$limit}", 3600, function () use ($limit) {
            return Destination::active()->featured()
                ->with('country')
                ->limit($limit)
                ->get();
        });
    }

    public function getFeaturedTours(int $limit = 6)
    {
        return Cache::remember("featured_tours_{$limit}", 3600, function () use ($limit) {
            return Tour::active()->featured()
                ->with(['category', 'destination'])
                ->limit($limit)
                ->get();
        });
    }

    public function getFeaturedPackages(int $limit = 4)
    {
        return Cache::remember("featured_packages_{$limit}", 3600, function () use ($limit) {
            return Package::active()->featured()
                ->with('destination')
                ->limit($limit)
                ->get();
        });
    }

    public function getTestimonials(int $limit = 6)
    {
        return Cache::remember("testimonials_{$limit}", 3600, function () use ($limit) {
            return Testimonial::active()->featured()->limit($limit)->get();
        });
    }

    public function getLatestBlogs(int $limit = 3)
    {
        return Cache::remember("latest_blogs_{$limit}", 3600, function () use ($limit) {
            return Blog::active()->published()
                ->with(['category', 'author'])
                ->latest('published_at')
                ->limit($limit)
                ->get();
        });
    }
}
