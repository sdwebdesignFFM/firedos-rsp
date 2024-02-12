<?php

namespace App\Http\Controllers;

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
            ->whereDate('starts_at', '>=', $request->startsAt)
            ->whereDate('ends_at', '<=', $request->endsAt)
            ->get();

        return CalendarEventResource::collection($events);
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

        return $event;
    }

    public function update(EventRequest $request, Calendar $calendar, CalendarEvent $event)
    {
        $event->update($request->validated());

        return $event;
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $event->delete();

        return response()->noContent();
    }
}
