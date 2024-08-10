<?php

namespace App\Models\StateMachines\Order;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

interface OrderStateContract
{
    public function confirmOrder();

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
     * @param array $shippingDocuments array<int, UploadedFile>
     * @param Carbon $shippingDate
     */
    public function ship(array $invoices, array $shippingDocuments, Carbon $shippingDate);
    public function deliver();
    public function cancel();
}
