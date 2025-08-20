<?php

namespace App\Http\Controllers;

use App\Actions\SearchFilesAndFolders;
use App\Http\Requests\SearchRequest;
use Inertia\Inertia;

class SearchController extends Controller
{
    /**
     * Display the search page
     */
    public function index(SearchRequest $request)
    {
        $validated = $request->validated();

        $results = SearchFilesAndFolders::run(
            query: $validated['query'] ?? '',
            filters: $validated['filters'] ?? [],
            user: auth()->user(),
            perPage: $validated['per_page'] ?? 20
        );

        return Inertia::render('Search/Index', [
            'files' => $results['files'],
            'folders' => $results['folders'],
            'filter_options' => $results['filter_options'],
            'total_results' => $results['total_results'],
            'meta' => [
                'current_page' => $results['files']->currentPage(),
                'last_page' => $results['files']->lastPage(),
                'per_page' => $results['files']->perPage(),
                'total' => $results['files']->total(),
            ],
        ]);
    }
}
