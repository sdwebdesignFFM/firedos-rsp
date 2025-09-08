<?php

namespace App\Policies;

use App\Models\ERP\ERPProject;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ERPProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): Response
    {
        return $user->hasRole('admin')
            ? Response::allow()
            : Response::deny('You do not have permission to view ERP projects.');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ERPProject $eRPProject): Response
    {
        return $user->hasRole('admin')
            ? Response::allow()
            : Response::deny('You do not have permission to view ERP projects.');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ERPProject $eRPProject): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ERPProject $eRPProject): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ERPProject $eRPProject): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ERPProject $eRPProject): bool
    {
        return $user->hasRole('admin');
    }
}
