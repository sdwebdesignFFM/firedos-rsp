<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;
use App\Notifications\OrderProcessingNotification;
use Illuminate\Support\Facades\DB;

class AcceptedOrderState extends BaseOrderState
{
    public function processOrder(array $documents)
    {
        try {
            DB::transaction(function () use ($documents) {
                $this->order->update([
                    'status' => OrderStatus::PROCESSING,
                ]);

                if (count($documents) > 0) {
                    $this->order->addMultipleMediaFromRequest(['documents'])
                        ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('orderConfirmationFiles'));
                }
            });
        } catch (\Throwable $th) {
            throw $th;
        }

        $this->order
            ->user
            ->notify(new OrderProcessingNotification($this->order));
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
