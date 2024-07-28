<?php

namespace App\Observers;

use App\Mail\EventDeletionMail;
use App\Models\CalendarEvent;
use Illuminate\Support\Facades\Mail;

class CalendarEventObserver
{
    public function deleting(CalendarEvent $calendarEvent): void
    {
        $calendarEvent->invitees()->each(fn ($invitee) => Mail::to($invitee->email)
            ->queue(new EventDeletionMail($calendarEvent)));
    }
}
