<?php

namespace App\Http\Controllers;

use App\Http\Resources\StickyNoteResource;
use App\Models\Board;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsArchiveController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Board $board)
    {
        $query = $board->stickyNotes()
            ->news()
            ->withTranslationsForUser($request->locale)
            ->visibleTo($request->user());

        // Apply search filter if provided
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $news = $query->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Boards/NewsArchive', [
            'board' => $board,
            'news' => Inertia::deepMerge(
                StickyNoteResource::collection($news)
            ),
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }
}
