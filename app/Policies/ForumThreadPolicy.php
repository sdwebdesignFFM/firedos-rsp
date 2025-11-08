<?php

namespace App\Policies;

use App\Models\ForumThread;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ForumThreadPolicy
{
    public function before(User $user)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ForumThread $forumThread): bool
    {
        // TODO
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ForumThread $forumThread): Response
    {
        return $user->id === $forumThread->user_id
            ? Response::allow()
            : Response::deny('You do not own this thread.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ForumThread $forumThread): Response
    {
        return $user->id === $forumThread->user_id
            ? Response::allow()
            : Response::deny('You do not own this thread.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ForumThread $forumThread): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ForumThread $forumThread): bool
    {
        //
    }

    public function markAsSolved(User $user, ForumThread $forumThread)
    {
        return $user->id === $forumThread->user_id
            ? Response::allow()
            : Response::deny('You do not own this thread.');
    }

    public function publish(User $user, ForumThread $forumThread): Response
    {
        return $user->hasPermissionTo('publish threads')
            ? Response::allow()
            : Response::deny('You do not have permission to publish threads.');
    }
}
