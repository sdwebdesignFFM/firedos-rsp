<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class CancelledOrderState extends BaseOrderState
{
    public function refund()
    {
        $this->order->update([
            'status' => OrderStatus::REFUNDED,
        ]);
    }
}
