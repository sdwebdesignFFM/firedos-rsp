<?php

namespace App\Http\Controllers;

use App\Http\Resources\StickyNoteResource;
use App\Models\Board;

class BoardController extends Controller
{
    public function __invoke(Board $board)
    {
        return inertia('Boards/Show', [
            'board' => $board,
            'pinnedNews' => StickyNoteResource::collection(
                $board->stickyNotes()->news()->pinned()->latest()->take(2)->get()
            ),
            'unpinnedNews' => StickyNoteResource::collection(
                $board->stickyNotes()->news()->unpinned()->latest()->take(3)->get()
            ),
            'stickyNotes' => StickyNoteResource::collection(
                $board->stickyNotes()->notes()->pinnedFirst()->latest()->get()
            ),
        ]);
    }
}
