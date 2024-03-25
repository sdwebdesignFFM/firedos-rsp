<?php

namespace App\Models\StateMachines\Order;

use App\Jobs\SendOrderToERPSystemJob;
use App\Models\Enums\OrderStatus;
use App\Models\Enums\RoleType;
use App\Models\User;
use App\Notifications\OrderConfirmationNotification;
use App\Notifications\OrderFinalizedNotification;

class DraftOrderState extends BaseOrderState
{
    public function finalize()
    {
        $this->order->update([
            'status' => OrderStatus::PENDING,
            'ordered_at' => now(),
        ]);

        $this->sendOrderConfirmation();
        $this->notifyAdminsForOrderFinalization();
        SendOrderToERPSystemJob::dispatch($this->order);
    }

    public function discard()
    {
        $this->order->update([
            'status' => OrderStatus::DISCARDED,
        ]);
    }

    private function sendOrderConfirmation()
    {
        $this->order
            ->user
            ->notify(new OrderConfirmationNotification($this->order));
    }

    private function notifyAdminsForOrderFinalization()
    {
        $admins = User::role(RoleType::ADMIN->value)->get();

        foreach ($admins as $admin) {
            $admin->notify(new OrderFinalizedNotification($this->order));
        }
    }
}
