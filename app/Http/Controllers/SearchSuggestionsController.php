<?php

namespace App\Http\Controllers;

use App\Actions\GetAllAccessibleFolders;
use App\Http\Requests\SearchSuggestionsRequest;
use App\Models\File;
use App\Models\Folder;
use App\Models\SearchHistory;

class SearchSuggestionsController extends Controller
{
    public function __invoke(SearchSuggestionsRequest $request)
    {
        $user = auth()->user();
        $accessibleFolders = GetAllAccessibleFolders::run($user)->pluck('id');

        $suggestions = collect();
        $query = $request->safe()->query;

        // Get recent searches
        $recentSearches = SearchHistory::where('user_id', $user->id)
            ->where('query', 'like', $query . '%')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->pluck('query')
            ->unique()
            ->map(fn($search) => [
                'text' => $search,
                'type' => 'search',
                'icon' => 'clock-rotate-left',
            ]);

        // Get file suggestions with folder info
        $fileSuggestions = File::whereIn('folder_id', $accessibleFolders)
            ->where('name', 'like', $query . '%')
            ->with('folder:id,name')
            ->limit(5)
            ->get()
            ->map(fn($file) => [
                'text' => $file->name,
                'type' => 'file',
                'icon' => 'file',
                'folder_id' => $file->folder_id,
                'folder_name' => $file->folder->name,
            ]);

        // Get folder suggestions
        $folderSuggestions = Folder::whereIn('id', $accessibleFolders)
            ->where('name', 'like', $query . '%')
            ->limit(5)
            ->get()
            ->map(fn($folder) => [
                'text' => $folder->name,
                'type' => 'folder',
                'icon' => 'folder',
                'folder_id' => $folder->id,
            ]);

        return response()->json([
            'suggestions' => $suggestions
                ->merge($recentSearches)
                ->merge($fileSuggestions)
                ->merge($folderSuggestions)
                ->take(10)
                ->values(),
        ]);
    }
}
