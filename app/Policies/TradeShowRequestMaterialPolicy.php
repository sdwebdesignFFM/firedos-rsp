<?php

namespace App\Policies;

use App\Models\Enums\RoleType;
use App\Models\TradeShowRequestMaterial;
use App\Models\User;

class TradeShowRequestMaterialPolicy
{
    public function before(User $user): bool
    {
        return $user->hasRole([RoleType::ADMIN, RoleType::STAFF]);
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TradeShowRequestMaterial $tradeShowRequestMaterial): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TradeShowRequestMaterial $tradeShowRequestMaterial): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TradeShowRequestMaterial $tradeShowRequestMaterial): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TradeShowRequestMaterial $tradeShowRequestMaterial): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TradeShowRequestMaterial $tradeShowRequestMaterial): bool
    {
        return false;
    }
}
