<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class DeliveredOrderState extends BaseOrderState
{
    public function return()
    {
        $this->order->update([
            'status' => OrderStatus::RETURNED,
        ]);
    }
}
