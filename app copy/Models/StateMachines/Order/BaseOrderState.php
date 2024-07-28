<?php

namespace App\Models\StateMachines\Order;

use App\Models\Order;

class BaseOrderState implements OrderStateContract
{

    public function __construct(public Order $order)
    {
        //
    }

    public function finalize()
    {
        throw new \Exception('Cannot finalize an order in this state');
    }

    public function declineOffer(string $reason)
    {
        throw new \Exception('Cannot decline an offer in this state');
    }

    public function discard()
    {
        throw new \Exception('Cannot discard an order in this state');
    }

    public function confirm(float $shippingCost, array $offerFiles, ?string $message = null)
    {
        throw new \Exception('Cannot confirm an order in this state');
    }

    public function process()
    {
        throw new \Exception('Cannot process an order in this state');
    }

    public function ship()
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
