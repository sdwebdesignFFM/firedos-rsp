<?php

namespace App\Actions;

use App\Http\Requests\StoreStickNoteRequest;
use App\Models\Board;
use App\Models\StickyNote;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateStickyNote
{
    use AsAction;

    public function handle(StoreStickNoteRequest $request, User $user, Board $board)
    {
        $stickyNote = $board->stickyNotes()->create([
            'type' => $request->safe()->type,
            'title' => $request->safe()->title,
            'body' => $request->safe()->body,
            'color' => $request->safe()->color,
            'is_pinned' => $request->safe()->is_pinned ?? false,
            'user_id' => $user->id,
        ]);

        if ($request->hasFile('image')) {
            $this->appendImage($stickyNote, $request);
        }

        return $stickyNote;
    }

    private function appendImage(StickyNote $stickyNote)
    {
        $stickyNote->addMediaFromRequest('image')
            ->toMediaCollection('sticky-note-images');
    }
}
