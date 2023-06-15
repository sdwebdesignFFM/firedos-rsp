<?php

namespace App\Http\Controllers;

use App\Http\Resources\StickyNoteResource;
use App\Models\Board;

class BoardController extends Controller
{
    public function __invoke(Board $board)
    {
        return inertia('Boards/Show', [
            'news' => StickyNoteResource::collection(
                $board->stickyNotes()->news()->get()
            ),
            'stickyNotes' => StickyNoteResource::collection(
                $board->stickyNotes()->notes()->get()
            ),
        ]);
    }
}
