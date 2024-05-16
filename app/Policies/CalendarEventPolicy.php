<?php

namespace App\Policies;

use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarType;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CalendarEventPolicy
{

    public function before(User $user)
    {
        if ($user->hasRole(['admin', 'staff'])) {
            return true;
        }
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CalendarEvent $calendarEvent): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Calendar $calendar): Response
    {
        if ($calendar->type === CalendarType::EVENT && $user->hasPermissionTo('create events')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to create events.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CalendarEvent $calendarEvent): Response
    {
        if ($calendarEvent->user_id === $user->id && $user->hasPermissionTo('update events')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to update this event.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CalendarEvent $calendarEvent): Response
    {
        if ($calendarEvent->user_id === $user->id && $user->hasPermissionTo('delete events')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to delete this event.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CalendarEvent $calendarEvent): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CalendarEvent $calendarEvent): bool
    {
        //
    }
}
