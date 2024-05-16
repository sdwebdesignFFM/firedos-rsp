<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Http\Resources\CalendarEventResource;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        return CalendarEventResource::collection($events->load('invitees'));
    }

    public function store(EventRequest $request, Calendar $calendar)
    {
        $this->authorize('create', [CalendarEvent::class, $calendar]);

        $event = DB::transaction(function () use ($calendar, $request) {
            $event = $calendar->events()->create([
                ...$request->safe()->only([
                    'title',
                    'description',
                    'type',
                    'starts_at',
                    'ends_at',
                    'is_full_day',
                    'location',
                    'link',
                    'reminder_time_in_minutes',
                ]),
                'user_id' => auth()->id(),
            ]);

            if ($request->boolean('is_full_day')) {
                $event->update([
                    'starts_at' => $event->starts_at->startOfDay(),
                    'ends_at' => $event->ends_at->addDay()->startOfDay(),
                ]);
            }

            if ($request->filled('selectedGroups')) {
                $groupParticipants = Group::find($request->selectedGroups)
                    ->flatMap(fn ($group) => $group->users)->pluck('email');
            }

            if ($request->filled('selectedParticipants')) {
                $request->collect('selectedParticipants')
                    ->merge($groupParticipants ?? collect())
                    ->unique()
                    ->each(fn ($participant) => $event->invite($participant));
            }

            return $event;
        });

        return CalendarEventResource::make($event->load('invitees'));
    }

    public function update(EventRequest $request, Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('update', $event);

        $event->update($request->only([
            'title',
            'description',
            'type',
            'starts_at',
            'ends_at',
            'is_full_day',
            'location',
            'link',
            'reminder_time_in_minutes',
        ]));

        if ($request->boolean('is_full_day')) {
            $event->update([
                'starts_at' => $event->starts_at->startOfDay(),
                'ends_at' => $event->ends_at->addDay()->startOfDay(),
            ]);
        }

        $event->invitees()->delete();

        if ($request->filled('selectedGroups')) {
            $groupParticipants = Group::find($request->selectedGroups)
                ->flatMap(fn ($group) => $group->users)->pluck('email');
        }

        if ($request->filled('selectedParticipants')) {
            $request->collect('selectedParticipants')
                ->merge($groupParticipants ?? collect())
                ->unique()
                ->each(fn ($participant) => $event->invite($participant));
        }

        return CalendarEventResource::make($event->load('invitees'));
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('delete', $event);
        $event->delete();

        return response()->noContent();
    }
}
