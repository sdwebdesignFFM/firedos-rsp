<?php

namespace App\Listeners;

use App\Events\FileDeletedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class DisableProductAfterFileDeletionListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(FileDeletedEvent $event): void
    {
        $event->file->products()->update([
            'file_id' => null,
            'published_at' => null,
        ]);

        // TODO: Send email to the product owners
    }
}
