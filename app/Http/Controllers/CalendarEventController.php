<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class CalendarEventController extends Controller
{
    public function index(Calendar $calendar)
    {
        $events = QueryBuilder::for($calendar->events())
            ->allowedFilters([
                AllowedFilter::scope('between')
            ])
            ->get();

        return $events;
    }

    public function store(EventRequest $request, Calendar $calendar)
    {
        $event = $calendar->events()->create([
            ...$request->safe()->only([
                'title',
                'description',
                'type',
                'starts_at',
                'ends_at',
                'location',
                'link',
                'reminder_time_in_minutes',
            ]),
            'user_id' => auth()->id(),
        ]);

        if ($request->filled('selectedParticipants')) {
            $request->collect('selectedParticipants')
                ->each(fn ($email) => $event->sendInvitationTo($email));
        }

        return back();
    }

    public function update(EventRequest $request, Calendar $calendar, CalendarEvent $event)
    {
        $event->update($request->validated());

        return back();
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $event->delete();

        return back();
    }
}
