<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;

class DraftOrderState extends BaseOrderState
{
    public function finalize()
    {
        $this->order->update([
            'status' => OrderStatus::PENDING,
            'ordered_at' => now(),
        ]);
    }

    public function discard()
    {
        $this->order->update([
            'status' => OrderStatus::DISCARDED,
        ]);
    }
}
