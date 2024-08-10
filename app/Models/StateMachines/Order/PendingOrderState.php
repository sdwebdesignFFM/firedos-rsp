<?php

namespace App\Models\StateMachines\Order;

use App\Mail\OfferDeclinedMail;
use App\Mail\OrderAcceptedMail;
use App\Models\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PendingOrderState extends BaseOrderState
{
    public function acceptOffer()
    {
        $this->order->update([
            'status' => OrderStatus::ACCEPTED,
        ]);

        Mail::to(config('mail.shop_email_address'))
            ->send(new OrderAcceptedMail($this->order));
    }

    public function declineOffer(string $reason)
    {
        DB::transaction(function () use ($reason) {
            $this->order->update([
                'status' => OrderStatus::DECLINED,
                'decline_reason' => $reason,
                'shipping_cost' => 0,
            ]);

            $this->order->clearMediaCollection('offerFiles');
        });

        Mail::to(config('mail.shop_email_address'))
            ->send(new OfferDeclinedMail($this->order, $reason));
    }

    public function cancel()
    {
        $this->order->update([
            'status' => OrderStatus::CANCELLED,
        ]);
    }
}
