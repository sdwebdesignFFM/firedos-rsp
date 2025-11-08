<?php

namespace App\Policies;

use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class StickyNotePolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, StickyNote $stickyNote): bool
    {
        // Published notes are visible to everyone
        if ($stickyNote->is_public) {
            return true;
        }

        // Users can view their own unpublished notes
        if ($stickyNote->user_id === $user->id) {
            return true;
        }

        // Admins can view all notes (handled by before() method)
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, StickyNoteType $type): Response
    {
        if ($type === StickyNoteType::NEWS) {
            return $user->hasPermissionTo('create news') ?
                Response::allow() :
                Response::deny('You do not have permission to create a news.');
        }

        if ($type === StickyNoteType::NOTE) {
            return $user->hasPermissionTo('create notes') ?
                Response::allow() :
                Response::deny('You do not have permission to create a note.');
        }

        return Response::deny('You do not have permission to create a sticky note.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StickyNote $stickyNote): Response
    {
        if ($stickyNote->type === StickyNoteType::NEWS) {
            return $user->hasPermissionTo('edit news') && $user->id === $stickyNote->user_id ?
                Response::allow() :
                Response::deny('You do not have permission to edit this news.');
        }

        if ($stickyNote->type === StickyNoteType::NOTE) {
            return $user->hasPermissionTo('edit notes') && $user->id === $stickyNote->user_id ?
                Response::allow() :
                Response::deny('You do not have permission to edit this note.');
        }

        return Response::deny('You do not have permission to edit this sticky note.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StickyNote $stickyNote): Response
    {
        if ($stickyNote->type === StickyNoteType::NEWS) {
            return $user->hasPermissionTo('delete news') && $user->id === $stickyNote->user_id ?
                Response::allow() :
                Response::deny('You do not have permission to delete this news.');
        }

        if ($stickyNote->type === StickyNoteType::NOTE) {
            return $user->hasPermissionTo('delete notes') && $user->id === $stickyNote->user_id ?
                Response::allow() :
                Response::deny('You do not have permission to delete this note.');
        }

        return Response::deny('You do not have permission to delete this sticky note.');
    }

    /**
     * Determine whether the user can publish the model.
     */
    public function publish(User $user, StickyNote $stickyNote): Response
    {
        return $user->hasPermissionTo('publish sticky notes')
            ? Response::allow()
            : Response::deny('You do not have permission to publish sticky notes.');
    }
}
