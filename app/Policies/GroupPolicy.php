<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GroupPolicy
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
    public function viewAny(User $user): Response
    {
        return $user->hasPermissionTo('view groups')
            ? Response::allow()
            : Response::deny('You do not have permission to view groups.');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Group $group): Response
    {
        return $user->hasPermissionTo('view groups')
            ? Response::allow()
            : Response::deny('You do not have permission to view groups.');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        return $user->hasPermissionTo('create groups')
            ? Response::allow()
            : Response::deny('You do not have permission to create groups.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Group $group): Response
    {
        return $user->hasPermissionTo('edit groups')
            ? Response::allow()
            : Response::deny('You do not have permission to edit groups.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Group $group): Response
    {
        return $user->hasPermissionTo('delete groups')
            ? Response::allow()
            : Response::deny('You do not have permission to delete groups.');
    }
}
