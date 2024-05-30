<?php

namespace App\Policies;

use App\Models\Enums\RoleType;
use App\Models\InternalOrderForm;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InternalOrderFormPolicy
{
    public function before(User $user)
    {
        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
            return true;
        }

        return false;
    }

    public function create(User $user)
    {
        return false;
    }
}
