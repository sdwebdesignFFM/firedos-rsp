<?php

namespace App\Policies;

use App\Models\Enums\RoleType;
use App\Models\TradeShowRequest;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TradeShowRequestPolicy
{
    public function before(User $user)
    {
        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
            return true;
        }

        return false;
    }


    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }
}
