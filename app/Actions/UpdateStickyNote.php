<?php

namespace App\Actions;

use App\Http\Requests\StickyNoteRequest;
use App\Models\StickyNote;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateStickyNote
{
    use AsAction;

    public function handle(StickyNoteRequest $request, StickyNote $stickyNote): StickyNote
    {
        $stickyNote->update([
            'title' => $request->safe()->title,
            'body' => $request->safe()->body,
            'color' => $request->safe()->color ?? null,
            'is_pinned' => $request->safe()->is_pinned ?? false,
            'locale' => $request->safe()->locale,
        ]);

        if ($request->hasFile('image')) {
            $this->appendImage($stickyNote, $request);
        }

        return $stickyNote;
    }

    private function appendImage(StickyNote $stickyNote): void
    {
        if ($stickyNote->hasMedia('sticky-note-images')) {
            $stickyNote->clearMediaCollection('sticky-note-images');
        }

        $stickyNote->addMediaFromRequest('image')
            ->toMediaCollection('sticky-note-images', 'do_public');
    }
}
