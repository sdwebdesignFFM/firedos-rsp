<?php

namespace App\Actions;

use App\Http\Requests\StickyNoteRequest;
use App\Models\Board;
use App\Models\StickyNote;
use App\Models\User;
use App\Notifications\StickyNoteApprovalRequestNotification;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateStickyNote
{
    use AsAction;

    public function handle(StickyNoteRequest $request, User $user, Board $board): StickyNote
    {
        $stickyNote = $board->stickyNotes()->create([
            'type' => $request->safe()->type,
            'title' => $request->safe()->title,
            'body' => $request->safe()->body,
            'color' => $request->safe()->color ?? null,
            'is_pinned' => $request->safe()->is_pinned ?? false,
            'user_id' => $user->id,
            'locale' => $request->safe()->locale,
            'is_public' => $user->hasPermissionTo('create news'),
        ]);

        if ($request->hasFile('image')) {
            $this->appendImage($stickyNote, $request);
        }

        // Notify admins if sticky note requires approval (partner-created notes)
        if (! $stickyNote->is_public) {
            $this->notifyAdmins($stickyNote);
        }

        return $stickyNote->load(['translations' => fn ($query) => $query->withUsersLocale()]);
    }

    private function appendImage(StickyNote $stickyNote): void
    {
        $stickyNote->addMediaFromRequest('image')
            ->toMediaCollection('sticky-note-images', 'do_public');
    }

    private function notifyAdmins(StickyNote $stickyNote): void
    {
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new StickyNoteApprovalRequestNotification($stickyNote));
        }
    }
}
