<?php

namespace App\Policies;

use App\Models\Enums\RoleType;
use App\Models\ForumCategory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ForumCategoryPolicy
{
    public function before(User $user)
    {
        if ($user->hasRole(RoleType::ADMIN)) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create categories');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ForumCategory $forumCategory): bool
    {
        return $user->hasPermissionTo('edit categories');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ForumCategory $forumCategory): bool
    {
        return $user->hasPermissionTo('delete categories');
    }
}
