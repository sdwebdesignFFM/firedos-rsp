<?php

namespace App\Models\StateMachines\Order;


interface OrderStateContract
{
    public function finalize();
    public function discard();
    public function declineOffer(string $reason);

    /**
     * @param float $shippingCost
     * @param array $offerFiles array<int, UplodedFile>
     * @param string|null $message
     */
    public function confirm(float $shippingCost, array $offerFiles, ?string $message = null);

    public function process();
    public function ship();
    public function deliver();
    public function cancel();
    public function return();
    public function refund();
}
