<?php

namespace App\Policies;

use App\Models\Enums\RoleType;
use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole([RoleType::ADMIN, RoleType::STAFF])) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Survey $survey): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Survey $survey): bool
    {
        return false;
    }

    public function delete(User $user, Survey $survey): bool
    {
        return false;
    }

    public function restore(User $user, Survey $survey): bool
    {
        return false;
    }

    public function forceDelete(User $user, Survey $survey): bool
    {
        return false;
    }
}
