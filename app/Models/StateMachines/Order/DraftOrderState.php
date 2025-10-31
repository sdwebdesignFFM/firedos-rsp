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
    public function confirmOrder(?int $requestedCreditAmount = null)
    {
        DB::transaction(function () use ($requestedCreditAmount) {
            $discount = $this->calculateDiscount($requestedCreditAmount);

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

    /**
     * Checks if the requested credit amount is valid and returns the discount amount.
     */
    private function calculateDiscount(?int $requestedCreditAmount): int
    {
        // Checks if the requested credit amount is null.
        if (! $requestedCreditAmount) {
            return 0;
        }

        // Gets the available credit for the user's organization.
        $availableCredit = $this->order
            ->user
            ->organization
            ->organizationBudgetForCurrentYear
            ->budget_amount;

        // Checks if the available credit is less than or equal to 0.
        if ($availableCredit <= 0) {
            return 0;
        }

        // Checks if the requested credit amount is greater than the available credit.
        // If so, then the discount amount is the available credit.
        $discount = $requestedCreditAmount > $availableCredit ?
            $availableCredit : $requestedCreditAmount;

        // It should return the discount or the total price if the discount is greater than the total price.
        return min($discount, $this->order->total_price);
    }
}
