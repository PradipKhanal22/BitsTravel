<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;

class SearchPublicController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    public function index(Request $request)
    {
        $query = $request->q ?? '';
        $type = $request->type;

        $results = $query ? $this->searchService->search($query, $type) : [];

        return view('search', compact('query', 'type', 'results'));
    }
}
