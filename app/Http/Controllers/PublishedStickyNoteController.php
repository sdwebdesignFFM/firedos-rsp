<?php

namespace App\Http\Controllers;

use App\Models\StickyNote;
use App\Notifications\StickyNotePublishedNotification;
use Illuminate\Http\Request;

class PublishedStickyNoteController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, StickyNote $stickyNote)
    {
        $this->authorize('publish', $stickyNote);

        $stickyNote->setPublic();

        // Notify the creator that their sticky note was approved
        $stickyNote->user->notify(new StickyNotePublishedNotification($stickyNote));

        return back();
    }
}
