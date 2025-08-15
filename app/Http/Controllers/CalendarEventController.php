<?php

namespace App\Http\Controllers;

use App\Actions\StoreCalendarEvent;
use App\Actions\UpdateCalendarEvent;
use App\Http\Requests\EventRequest;
use App\Http\Resources\CalendarEventResource;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;

class CalendarEventController extends Controller
{
    public function index(Request $request, Calendar $calendar)
    {
        $this->validate($request, [
            'startsAt' => 'required|date',
            'endsAt' => 'required|date|after:startsAt',
        ]);

        $events = $calendar->events()
            ->with(['invitees', 'creator'])
            ->whereDate('starts_at', '>=', $request->startsAt)
            ->whereDate('ends_at', '<=', $request->endsAt)
            ->get();

        return CalendarEventResource::collection($events);
    }

    public function store(EventRequest $request, Calendar $calendar)
    {
        $this->authorize('create', [CalendarEvent::class, $calendar]);

        $event = StoreCalendarEvent::run($calendar, $request->toDto());

        return CalendarEventResource::make($event->load(['invitees', 'creator']));
    }

    public function show(Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('view', $event);

        return inertia('Calendar/Event/Show', [
            'calendar' => $calendar,
            'event' => $event->load(['invitees', 'creator']),
        ]);
    }

    public function update(EventRequest $request, Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('update', $event);

        UpdateCalendarEvent::run($event, $request->toDto());

        return CalendarEventResource::make($event->load(['invitees', 'creator']));
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('delete', $event);
        $event->delete();

        return response()->noContent();
    }
}
