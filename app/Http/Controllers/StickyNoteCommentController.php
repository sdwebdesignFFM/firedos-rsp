<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\StickyNote;

class StickyNoteCommentController extends Controller
{
    public function store(StoreCommentRequest $request, StickyNote $stickyNote)
    {
        $stickyNote->comments()->create([
            'user_id' => auth()->id(),
            'parent_id' => $request->safe()->parent_id,
            'body' => $request->safe()->body,
        ]);

        return back();
    }

    public function destroy()
    {
        //
    }
}
