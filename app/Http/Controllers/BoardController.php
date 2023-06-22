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
            'news' => StickyNoteResource::collection(
                $board->stickyNotes()->news()->latest()->take(3)->get()
            ),
            'stickyNotes' => StickyNoteResource::collection(
                $board->stickyNotes()->notes()->latest()->get()
            ),
        ]);
    }
}
