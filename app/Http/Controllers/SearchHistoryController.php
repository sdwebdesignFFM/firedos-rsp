<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSearchHistoryRequest;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class SearchHistoryController extends Controller
{
    /**
     * Display a listing of search history.
     */
    public function index(Request $request)
    {
        $history = SearchHistory::forUser(auth()->user())
            ->history() // Only get non-saved searches
            ->recentUnique(20);

        return response()->json([
            'history' => $history->values(),
        ]);
    }

    /**
     * Store a new search in history.
     */
    public function store(StoreSearchHistoryRequest $request)
    {
        $validated = $request->validated();

        SearchHistory::create([
            'user_id' => auth()->id(),
            'query' => $validated['query'],
            'filters' => $request->input('filters', []),
        ]);

        return response()->json([
            'message' => 'Search history saved',
        ]);
    }
}
