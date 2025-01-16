<?php

namespace App\Models\StateMachines\Order;

use Illuminate\Support\Carbon;

interface OrderStateContract
{
    public function confirmOrder(?int $requestedCreditAmount = null);

    public function discard();

    /**
     * @param float $shippingCost
     * @param array $offerFiles array<int, UploadedFile>
     * @param string|null $message
     */
    public function createOffer(float $shippingCost, array $offerFiles, ?string $message = null);
    public function acceptOffer();
    public function declineOffer(string $reason);

    /**
     * @param array $documents array<int, UploadedFile>
     */
    public function processOrder(array $documents);

    /**
     * @param array $invoices array<int, UploadedFile>
     * @param array $documents array<int, UploadedFile>
     * @param Carbon $shippingDate
     */
    public function ship(array $invoices, array $documents, Carbon $shippingDate);
    public function deliver();
    public function cancel();
}
