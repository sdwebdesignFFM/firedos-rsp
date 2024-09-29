<?php

namespace App\Http\Controllers;

use App\Actions\HandleEventParticipants;
use App\Http\Requests\EventRequest;
use App\Http\Resources\CalendarEventResource;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\RoleType;
use App\Models\Group;
use App\Models\User;
use App\Notifications\CalendarEventApprovalRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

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

        // REFACTOR: Should be an action
        $event = DB::transaction(function () use ($calendar, $request) {
            $user = auth()->user();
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
                'user_id' => $user->id,
                'approval_status' => $user->hasRole(RoleType::PARTNER) ? CalendarEventApprovalStatus::PENDING : CalendarEventApprovalStatus::APPROVED,
            ]);

            if ($request->boolean('is_full_day')) {
                $event->update([
                    'starts_at' => $event->starts_at->startOfDay(),
                    'ends_at' => $event->ends_at->addDay()->startOfDay(),
                ]);
            }

            if ($request->filled('selectedGroups')) {
                $groupParticipants = Group::find($request->selectedGroups)
                    ->flatMap(fn($group) => $group->users)->pluck('email');
            }

            if ($request->filled('selectedParticipants')) {
                $request->collect('selectedParticipants')
                    ->merge($groupParticipants ?? collect())
                    ->unique()
                    ->each(fn($participant) => $event->invite($participant));
            }

            if ($user->hasRole(RoleType::PARTNER)) {
                Notification::send(
                    notifiables: User::role(RoleType::ADMIN)->get(),
                    notification: new CalendarEventApprovalRequestNotification($event)
                );
            }

            return $event;
        });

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

        HandleEventParticipants::run($event, $request);

        return CalendarEventResource::make($event->load(['invitees', 'creator']));
    }

    public function destroy(Calendar $calendar, CalendarEvent $event)
    {
        $this->authorize('delete', $event);
        $event->delete();

        return response()->noContent();
    }
}
