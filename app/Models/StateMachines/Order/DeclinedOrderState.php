<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;
use App\Notifications\NewOfferNotification;
use Illuminate\Support\Facades\DB;

class DeclinedOrderState extends BaseOrderState
{
    public function createOffer(float $shippingCost, array $offerFiles, ?string $message = null)
    {
        DB::transaction(function () use ($shippingCost) {
            $this->order->update([
                'status' => OrderStatus::PENDING,
                'shipping_cost' => $shippingCost,
            ]);

            $this->order->addMultipleMediaFromRequest(['offerFiles'])
                ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('offerFiles'));
        });

        $this->order
            ->user
            ->notify(new NewOfferNotification($this->order, $message));
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
