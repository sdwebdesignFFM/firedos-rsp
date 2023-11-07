<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class ProcessedOrderState extends BaseOrderState
{
    public function ship()
    {
        $this->order->update([
            'status' => OrderStatus::SHIPPED,
        ]);
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
