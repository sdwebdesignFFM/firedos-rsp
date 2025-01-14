<?php

namespace App\Policies;

use App\Models\Calendar;
use App\Models\Enums\RoleType;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CalendarPolicy
{

    public function before(User $user)
    {
        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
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
    public function view(User $user, Calendar $calendar): Response
    {
        $userGroup = $user->groups;

        if (
            $calendar->isPublic() ||
            $calendar->groups->intersect($userGroup)->isNotEmpty()
        ) {
            return Response::allow();
        }

        return Response::deny();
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
    public function update(User $user, Calendar $calendar): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Calendar $calendar): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Calendar $calendar): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Calendar $calendar): bool
    {
        //
    }
}
