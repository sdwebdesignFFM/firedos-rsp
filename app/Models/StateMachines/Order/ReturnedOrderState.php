<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class ReturnedOrderState extends BaseOrderState
{
    public function refund()
    {
        $this->order->update([
            'status' => OrderStatus::REFUNDED,
        ]);
    }
}
