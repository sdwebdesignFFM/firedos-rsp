<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class PendingOrderState extends BaseOrderState
{
    public function confirm()
    {
        $this->order->update([
            'status' => OrderStatus::CONFIRMED,
        ]);
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
