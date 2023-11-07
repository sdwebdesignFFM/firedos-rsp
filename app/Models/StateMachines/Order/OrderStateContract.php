<?php

namespace App\Models\StateMachines\Order;


interface OrderStateContract
{
    public function finalize();
    public function discard();
    public function confirm();
    public function process();
    public function ship();
    public function deliver();
    public function cancel();
    public function return();
    public function refund();
}
