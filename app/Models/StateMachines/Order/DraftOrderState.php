<?php

namespace App\Models\StateMachines\Order;

use App\Jobs\SendOrderToERPSystemJob;
use App\Mail\OrderFinalizedMail;
use App\Models\Enums\OrderStatus;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Support\Facades\Mail;

class DraftOrderState extends BaseOrderState
{
    public function confirmOrder()
    {
        $this->order->update([
            'status' => OrderStatus::CONFIRMED,
            'ordered_at' => now(),
        ]);

        $this->sendOrderConfirmation();
        $this->sendOrderFinalizationToServiceMail();
        SendOrderToERPSystemJob::dispatch($this->order);
    }

    public function discard()
    {
        $this->order->update([
            'status' => OrderStatus::DISCARDED,
        ]);
    }

    private function sendOrderConfirmation()
    {
        $this->order
            ->user
            ->notify(new OrderConfirmationNotification($this->order));
    }

    private function sendOrderFinalizationToServiceMail()
    {
        Mail::to(config('mail.shop_email_address'))
            ->send(new OrderFinalizedMail($this->order));
    }
}
