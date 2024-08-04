<?php

namespace App\Models\StateMachines\Order;

use App\Models\Order;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

class BaseOrderState implements OrderStateContract
{

    public function __construct(public Order $order)
    {
        //
    }

    public function confirmOrder()
    {
        throw new \Exception('Cannot finalize an order in this state');
    }

    public function createOffer(float $shippingCost, array $offerFiles, ?string $message = null)
    {
        throw new \Exception('Cannot create an offer in this state');
    }

    public function acceptOffer()
    {
        throw new \Exception('Cannot accept an offer in this state');
    }

    public function declineOffer(string $reason)
    {
        throw new \Exception('Cannot decline an offer in this state');
    }

    public function discard()
    {
        throw new \Exception('Cannot discard an order in this state');
    }

    public function processOrder(array $documents)
    {
        throw new \Exception('Cannot confirm an order in this state');
    }

    public function ship(UploadedFile $invoice, array $shippingDocuments, Carbon $shippingDate)
    {
        throw new \Exception('Cannot ship an order in this state');
    }

    public function deliver()
    {
        throw new \Exception('Cannot deliver an order in this state');
    }

    public function cancel()
    {
        throw new \Exception('Cannot cancel an order in this state');
    }

    public function return()
    {
        throw new \Exception('Cannot return an order in this state');
    }

    public function refund()
    {
        throw new \Exception('Cannot refund an order in this state');
    }
}
