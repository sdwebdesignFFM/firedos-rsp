<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class ShippedOrderState extends BaseOrderState
{
    public function deliver()
    {
        $this->order->update([
            'status' => OrderStatus::DELIVERED,
        ]);
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
