<?php

namespace App\Services;

use App\Models\Tour;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Activity;
use App\Models\Blog;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
    public function search(string $query, ?string $type = null): array
    {
        $results = [];

        if (!$type || $type === 'tours') {
            $results['tours'] = Tour::active()
                ->where('title', 'LIKE', "%{$query}%")
                ->with(['category', 'destination'])
                ->limit(10)
                ->get();
        }

        if (!$type || $type === 'packages') {
            $results['packages'] = Package::active()
                ->where('title', 'LIKE', "%{$query}%")
                ->with('destination')
                ->limit(10)
                ->get();
        }

        if (!$type || $type === 'destinations') {
            $results['destinations'] = Destination::active()
                ->where('name', 'LIKE', "%{$query}%")
                ->with('country')
                ->limit(10)
                ->get();
        }

        if (!$type || $type === 'hotels') {
            $results['hotels'] = Hotel::active()
                ->where('name', 'LIKE', "%{$query}%")
                ->with('destination')
                ->limit(10)
                ->get();
        }

        if (!$type || $type === 'activities') {
            $results['activities'] = Activity::active()
                ->where('title', 'LIKE', "%{$query}%")
                ->with('destination')
                ->limit(10)
                ->get();
        }

        if (!$type || $type === 'blogs') {
            $results['blogs'] = Blog::active()
                ->published()
                ->where('title', 'LIKE', "%{$query}%")
                ->limit(10)
                ->get();
        }

        return $results;
    }

    public function searchTours(array $filters = [])
    {
        $query = Tour::active()->with(['category', 'destination']);

        if (!empty($filters['destination_id'])) {
            $query->where('destination_id', $filters['destination_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['duration'])) {
            $query->where('duration_days', $filters['duration']);
        }

        if (!empty($filters['difficulty'])) {
            $query->where('difficulty', $filters['difficulty']);
        }

        if (!empty($filters['search'])) {
            $query->where('title', 'LIKE', "%{$filters['search']}%");
        }

        $sortBy = $filters['sort'] ?? 'created_at';
        $sortDir = $filters['direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDir);

        return $query->paginate(12);
    }

    public function searchPackages(array $filters = [])
    {
        $query = Package::active()->with('destination');

        if (!empty($filters['destination_id'])) {
            $query->where('destination_id', $filters['destination_id']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['duration'])) {
            $query->where('duration_days', $filters['duration']);
        }

        if (!empty($filters['search'])) {
            $query->where('title', 'LIKE', "%{$filters['search']}%");
        }

        return $query->paginate(12);
    }
}
