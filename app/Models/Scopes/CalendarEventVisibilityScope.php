<?php

namespace App\Models\Scopes;

use App\Models\Enums\CalendarType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class CalendarEventVisibilityScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $user = auth()->user();

        $builder->when(
            $user?->hasRole(['admin', 'staff']),
            function ($query) {
                // If the user is an admin or staff, no additional filtering is applied.
                return $query;
            },
            function ($query) use ($user) {
                // For other users, apply filtering based on the calendar type, invitations, approval status, or event ownership.
                return $query->where(function ($subQuery) use ($user) {
                    $subQuery->whereHas('calendar', function ($q) {
                        $q->where('type', CalendarType::EVENT);
                    })->orWhereHas('invitees', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })->orWhere('user_id', $user->id);
                })->where(function ($subQuery) use ($user) {
                    $subQuery->where('approval_status', '!=', 'pending')
                        ->orWhere('user_id', $user->id);
                });
            }
        );
    }
}
