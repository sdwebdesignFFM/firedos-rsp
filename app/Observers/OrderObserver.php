<?php

namespace App\Observers;

use App\Models\Enums\OrderStatus;
use App\Models\Order;

class OrderObserver
{

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($this->shouldRefundBudget($order)) {
            $order->user
                ->organization
                ->refundDiscount($order->discount);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        if ($this->shouldRefundBudget($order)) {
            $order->user
                ->organization
                ->refundDiscount($order->discount);
        }
    }

    private function shouldRefundBudget(Order $order): bool
    {
        return $order->wasChanged('status') &&
            in_array($order->status, [OrderStatus::DISCARDED, OrderStatus::CANCELLED]) &&
            $order->discount > 0;
    }
}
