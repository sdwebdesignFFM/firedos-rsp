<?php

namespace App\Models\StateMachines\Order;

use App\Models\Enums\OrderStatus;
use App\Notifications\OrderShippedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessingOrderState extends BaseOrderState
{
    public function ship(UploadedFile $invoice, array $shippingDocuments, Carbon $shippingDate)
    {
        try {
            DB::transaction(function () use ($shippingDate) {
                $this->order->update([
                    'status' => OrderStatus::SHIPPED,
                    'shipped_at' => $shippingDate,
                ]);

                $this->order->addMediaFromRequest('invoice')
                    ->toMediaCollection('invoice');

                $this->order->addMultipleMediaFromRequest(['shippingDocuments'])
                    ->each(fn ($fileAdder) => $fileAdder->toMediaCollection('shippingDocuments'));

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
