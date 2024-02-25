<?php

namespace App\Listeners;

use App\Events\OrderFinalized;
use App\Notifications\OrderConfirmationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderConfirmationListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(OrderFinalized $event): void
    {
        $event->order
            ->user
            ->notify(new OrderConfirmationNotification($event->order));
    }
}
