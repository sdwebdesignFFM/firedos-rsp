<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;
use App\Notifications\NewOfferNotification;
use Illuminate\Support\Facades\DB;

class ConfirmedOrderState extends BaseOrderState
{
    public function createOffer(float $shippingCost, array $offerFiles, ?string $message = null)
    {
        try {
            DB::transaction(function () use ($shippingCost) {
                $this->order->update([
                    'status' => OrderStatus::PENDING,
                    'shipping_cost' => $shippingCost,
                ]);

                $this->order->addMultipleMediaFromRequest(['offerFiles'])
                    ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('offerFiles'));
            });
        } catch (\Throwable $th) {
            throw $th;
        }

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
