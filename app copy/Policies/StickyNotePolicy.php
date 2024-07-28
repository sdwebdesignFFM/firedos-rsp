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
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\StickyNote  $stickyNote
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, StickyNote $stickyNote): bool
    {
        return true;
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
}
