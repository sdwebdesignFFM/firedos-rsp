<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;
use App\Notifications\OrderShippedNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessingOrderState extends BaseOrderState
{
    public function ship(array $invoices, array $documents, Carbon $shippingDate)
    {
        try {
            DB::transaction(function () use ($shippingDate, $invoices, $documents) {
                $this->order->update([
                    'status' => OrderStatus::SHIPPED,
                    'shipped_at' => $shippingDate,
                ]);

                if (count($invoices) > 0) {
                    $this->order->addMultipleMediaFromRequest(['invoices'])
                        ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('invoices'));
                }

                if (count($documents) > 0) {
                    $this->order->addMultipleMediaFromRequest(['documents'])
                        ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('shippingDocuments'));
                }

                $this->order->user->notify(new OrderShippedNotification($this->order));
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
