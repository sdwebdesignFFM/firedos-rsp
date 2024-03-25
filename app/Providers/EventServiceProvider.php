<?php

namespace App\Providers;

use App\Events\FileDeletedEvent;
use App\Events\ForumPostCreated;
use App\Listeners\DisableProductAfterFileDeletionListener;
use App\Listeners\SendNewPostNotificationListener;
use App\Models\Message;
use App\Observers\MessageObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The model observers for your application.
     *
     * @var array
     */
    protected $observers = [
        Message::class => [MessageObserver::class],
    ];

    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        FileDeletedEvent::class => [
            DisableProductAfterFileDeletionListener::class,
        ],
        ForumPostCreated::class => [
            SendNewPostNotificationListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
