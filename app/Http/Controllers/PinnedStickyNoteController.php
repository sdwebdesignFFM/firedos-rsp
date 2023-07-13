<?php

namespace App\Http\Controllers;

use App\Models\StickyNote;
use Illuminate\Http\Request;

class PinnedStickyNoteController extends Controller
{
    public function store(StickyNote $stickyNote)
    {
        $stickyNote->pin();

        return back();
    }

    public function destroy(StickyNote $stickyNote)
    {
        $stickyNote->unpin();

        return back();
    }
}
