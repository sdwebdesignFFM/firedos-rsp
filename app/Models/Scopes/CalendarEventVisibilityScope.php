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
        $builder->when(
            auth()->user()?->hasRole(['admin', 'staff']),
            function ($query) {
                // If the user is an admin or staff, no additional filtering is applied.
                return $query;
            },
            function ($query) {
                // For other users, apply filtering based on the calendar type, invitations, or event ownership.
                return $query->whereHas('calendar', function ($query) {
                    $query->where('type', CalendarType::EVENT);
                })->orWhereHas('invitees', function ($query) {
                    $query->where('user_id', auth()->id());
                })->orWhere('user_id', auth()->id());
            }
        );
    }
}
