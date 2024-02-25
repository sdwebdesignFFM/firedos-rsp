<?php

namespace App\Listeners;

use App\Events\OrderFinalized;
use App\Models\Enums\RoleType;
use App\Models\User;
use App\Notifications\OrderFinalizedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyAdminListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(OrderFinalized $event): void
    {
        $admins = User::query()
            ->whereRelation('roles', 'name', RoleType::ADMIN)
            ->get();

        foreach ($admins as $admin) {
            $admin->notify(new OrderFinalizedNotification($event->order));
        }
    }
}
