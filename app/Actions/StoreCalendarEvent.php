<?php

namespace App\Actions;

use App\DTO\EventRequestDto;
use App\Models\Calendar;
use App\Models\CalendarEvent;
use App\Models\Enums\CalendarEventApprovalStatus;
use App\Models\Enums\RoleType;
use App\Models\Group;
use App\Models\User;
use App\Notifications\CalendarEventApprovalRequestNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Lorisleiva\Actions\Concerns\AsAction;

class StoreCalendarEvent
{
    use AsAction;

    public function handle(Calendar $calendar, EventRequestDto $data): CalendarEvent
    {
        return DB::transaction(function () use ($calendar, $data) {
            $event = $this->createEvent($calendar, $data);

            $this->handleFullDayEvent($event, $data);

            $this->inviteParticipants($event, $data);

            $this->notifyAdminsIfPartnerEvent($event);

            return $event;
        });
    }

    private function createEvent(Calendar $calendar, EventRequestDto $data): CalendarEvent
    {
        $eventData = $this->prepareEventData($data);

        return $calendar->events()->create($eventData);
    }

    private function prepareEventData(EventRequestDto $data): array
    {
        $user = auth()->user();
        // Get the timezone for parsing (use specified timezone or user's timezone)
        $inputTimezone = $data->timezone ?? $user->timezone ?? 'UTC';

        // Convert times to UTC if a timezone is specified
        $startsAt = $this->convertToUTC($data->startsAt, $inputTimezone);
        $endsAt = $this->convertToUTC($data->endsAt, $inputTimezone);

        return [
            'title' => $data->title,
            'description' => $data->description,
            'type' => $data->type,
            'is_full_day' => $data->isFullDay,
            'location' => $data->location,
            'link' => $data->link,
            'reminder_time_in_minutes' => $data->reminderTimeInMinutes,
            'timezone' => $data->timezone,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'user_id' => $user->id,
            'approval_status' => $this->determineApprovalStatus($user),
        ];
    }

    private function convertToUTC(string $datetime, string $timezone): string
    {
        $datetime = Carbon::parse($datetime, $timezone);

        return $timezone === 'UTC'
            ? $datetime->toDateTimeString()
            : $datetime->copy()->setTimezone('UTC')->toDateTimeString();
    }

    private function determineApprovalStatus(User $user): CalendarEventApprovalStatus
    {
        return $user->hasRole(RoleType::PARTNER)
            ? CalendarEventApprovalStatus::PENDING
            : CalendarEventApprovalStatus::APPROVED;
    }

    private function handleFullDayEvent(CalendarEvent $event, EventRequestDto $data): void
    {
        if ($data->isFullDay) {
            $event->update([
                'starts_at' => $event->starts_at->startOfDay(),
                'ends_at' => $event->ends_at->addDay()->startOfDay(),
            ]);
        }
    }

    private function inviteParticipants(CalendarEvent $event, EventRequestDto $data): void
    {
        $participants = $this->collectParticipants($data);

        $participants->each(fn ($email) => $event->invite($email));
    }

    private function collectParticipants(EventRequestDto $data): \Illuminate\Support\Collection
    {
        $participants = collect();

        if ($data->selectedGroups) {
            $groupParticipants = Group::find($data->selectedGroups)
                ->flatMap(fn ($group) => $group->users)
                ->pluck('email');

            $participants = $participants->merge($groupParticipants);
        }

        if ($data->selectedParticipants) {
            $participants = $participants->merge($data->selectedParticipants);
        }

        return $participants->unique();
    }

    private function notifyAdminsIfPartnerEvent(CalendarEvent $event): void
    {
        if (auth()->user()->hasRole(RoleType::PARTNER)) {
            Notification::send(
                notifiables: User::role(RoleType::ADMIN)->get(),
                notification: new CalendarEventApprovalRequestNotification($event)
            );
        }
    }
}
