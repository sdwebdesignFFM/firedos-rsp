<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrganizationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return $user->hasPermissionTo('view organization')
            ? Response::allow()
            : Response::deny('You do not have permission to view organizations.');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Organization $organization): Response
    {
        return $user->hasPermissionTo('view organization')
            ? Response::allow()
            : Response::deny('You do not have permission to view an organization.');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        return $user->hasPermissionTo('create organization')
            ? Response::allow()
            : Response::deny('You do not have permission to create an organization.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Organization $organization): Response
    {
        return $user->hasPermissionTo('edit organization')
            ? Response::allow()
            : Response::deny('You do not have permission to update an organization.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Organization $organization): Response
    {
        return $user->hasPermissionTo('delete organization')
            ? Response::allow()
            : Response::deny('You do not have permission to delete an organization.');
    }
}
