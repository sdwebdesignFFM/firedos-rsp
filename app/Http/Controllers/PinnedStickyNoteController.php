<?php

namespace App\Http\Controllers;

use App\Models\StickyNote;

class PinnedStickyNoteController extends Controller
{
    public function store(StickyNote $stickyNote)
    {
        $stickyNote->pin();

        return response()->noContent();
    }

    public function destroy(StickyNote $stickyNote)
    {
        $stickyNote->unpin();

        return response()->noContent();
    }
}
