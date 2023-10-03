<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class ConfirmedOrderState extends BaseOrderState
{
    public function process()
    {
        $this->order->update([
            'status' => OrderStatus::PROCESSING,
        ]);
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
