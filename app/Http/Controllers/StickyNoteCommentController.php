<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\StickyNote;
use App\Notifications\StickyNoteCommentedNotification;

class StickyNoteCommentController extends Controller
{
    public function store(StoreCommentRequest $request, StickyNote $stickyNote)
    {
        $comment = $stickyNote->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $request->safe()->parent_id,
            'body' => $request->safe()->body,
        ]);

        if ($stickyNote->user && ! $stickyNote->user->is($comment->user)) {
            $stickyNote->user->notify(new StickyNoteCommentedNotification(
                $stickyNote,
                $comment
            ));
        }

        return back();
    }

    public function destroy()
    {
        //
    }
}
