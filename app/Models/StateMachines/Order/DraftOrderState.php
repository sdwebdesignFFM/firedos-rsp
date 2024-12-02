<?php

namespace App\Models\StateMachines\Order;

use App\Jobs\SendOrderToERPSystemJob;
use App\Mail\OrderFinalizedMail;
use App\Models\Enums\OrderStatus;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DraftOrderState extends BaseOrderState
{
    public function confirmOrder()
    {
        DB::transaction(function () {
            $discount = $this->calculateDiscount();

            $this->order->update([
                'status' => OrderStatus::CONFIRMED,
                'ordered_at' => now(),
                'discount' => $discount,
            ]);

            $this->order->user->organization->organizationBudgetForCurrentYear()
                // in cents
                ->decrement('budget_amount', $discount * 100);
        });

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

    private function calculateDiscount(): int
    {
        $availableCredit = $this->order
            ->user
            ->organization
            ->organizationBudgetForCurrentYear
            ->budget_amount;

        return $availableCredit > 0 ? min($availableCredit, $this->order->total_price) : 0;
    }
}
