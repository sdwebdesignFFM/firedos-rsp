<?php

namespace App\Policies;

use App\Models\Enums\OrderStatus;
use App\Models\Enums\RoleType;
use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    public function before(User $user)
    {
        if ($user->hasRole(RoleType::ADMIN)) {
            return true;
        }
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
    public function view(User $user, Order $order): Response
    {
        return $user->id === $order->user_id
            ? Response::allow()
            : Response::deny('You do not have permission to view this order.');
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
    public function update(User $user, Order $order): Response
    {
        return $user->id === $order->user_id && $order->status === OrderStatus::DRAFT
            ? Response::allow()
            : Response::deny('You do not have permission to update this order.');
    }

    public function confirm(User $user, Order $order): Response
    {
        return $order->status === OrderStatus::PENDING &&
            $user->hasRole([RoleType::ADMIN, RoleType::STAFF])
            ? Response::allow()
            : Response::deny('You do not have permission to confirm this order.');
    }

    public function declineOffer(User $user, Order $order): Response
    {
        return $order->status === OrderStatus::PENDING &&
            $order->user_id === $user->id
            ? Response::allow()
            : Response::deny('You do not have permission to decline this offer.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        //
    }
}
