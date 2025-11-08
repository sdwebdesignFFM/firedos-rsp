<?php

namespace App\Http\Controllers;

use App\Http\Resources\StickyNoteResource;
use App\Models\Board;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        return Board::all();
    }

    public function show(Request $request, Board $board)
    {
        return inertia('Boards/Show', [
            'board' => $board,
            'pinnedNews' => StickyNoteResource::collection(
                $board->stickyNotes()->news()
                    ->withTranslationsForUser($request->locale)
                    ->visibleTo($request->user())
                    ->pinned()
                    ->latest()
                    ->take(2)
                    ->get()
            ),
            'unpinnedNews' => StickyNoteResource::collection(
                $board->stickyNotes()->news()
                    ->withTranslationsForUser($request->locale)
                    ->visibleTo($request->user())
                    ->unpinned()
                    ->latest()
                    ->take(3)
                    ->get()
            ),
        ]);
    }
}
