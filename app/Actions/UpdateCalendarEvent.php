<?php

namespace App\Actions;

use App\DTO\EventRequestDto;
use App\Models\CalendarEvent;
use Illuminate\Support\Carbon;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCalendarEvent
{
    use AsAction;

    public function handle(CalendarEvent $event, EventRequestDto $data): CalendarEvent
    {
        // Track if non-participant fields have changed
        $eventDataChanged = $this->updateEventData($event, $data);

        $fullDayChanged = $this->handleFullDayEvent($event, $data);

        // Clear the tracked changes before handling participants to avoid false positives
        if (! $eventDataChanged && ! $fullDayChanged) {
            $event->syncOriginal();
        }

        HandleEventParticipants::run($event, $data);

        return $event;
    }

    private function updateEventData(CalendarEvent $event, EventRequestDto $data): bool
    {
        $updateData = $this->prepareUpdateData($data, $event);

        // Only update fields that have actually changed
        $changedData = array_filter($updateData, function ($value, $key) use ($event) {
            // For datetime fields, compare the actual datetime value
            if (in_array($key, ['starts_at', 'ends_at'])) {
                return $event->getRawOriginal($key) !== $value;
            }

            return $value !== $event->$key;
        }, ARRAY_FILTER_USE_BOTH);

        if (! empty($changedData)) {
            $event->update($changedData);

            return true;
        }

        return false;
    }

    private function prepareUpdateData(EventRequestDto $data, CalendarEvent $event): array
    {
        $updateData = [];

        // Only include fields that are present in the request
        if ($data->title) {
            $updateData['title'] = $data->title;
        }
        if ($data->description) {
            $updateData['description'] = $data->description;
        }
        if ($data->type) {
            $updateData['type'] = $data->type;
        }
        if ($data->isFullDay) {
            $updateData['is_full_day'] = $data->isFullDay;
        }
        if ($data->location) {
            $updateData['location'] = $data->location;
        }
        if ($data->link) {
            $updateData['link'] = $data->link;
        }
        if ($data->reminderTimeInMinutes) {
            $updateData['reminder_time_in_minutes'] = $data->reminderTimeInMinutes;
        }
        if ($data->timezone) {
            $updateData['timezone'] = $data->timezone;
        }

        // Handle datetime fields with timezone conversion
        if ($data->startsAt || $data->endsAt) {
            // Get the timezone for parsing (use specified timezone, event's timezone, or user's timezone)
            $inputTimezone = $data->timezone ?? $event->timezone ?? auth()->user()->timezone ?? 'UTC';

            if ($data->startsAt) {
                $updateData['starts_at'] = $this->convertToUTC($data->startsAt, $inputTimezone);
            }
            if ($data->endsAt) {
                $updateData['ends_at'] = $this->convertToUTC($data->endsAt, $inputTimezone);
            }
        }

        return $updateData;
    }

    private function convertToUTC(string $datetime, string $timezone): string
    {
        if ($timezone === 'UTC') {
            return $datetime;
        }

        return Carbon::parse($datetime, $timezone)
            ->setTimezone('UTC')
            ->toDateTimeString();
    }

    private function handleFullDayEvent(CalendarEvent $event, EventRequestDto $data): bool
    {
        if ($data->isFullDay) {
            $originalStart = $event->getRawOriginal('starts_at');
            $originalEnd = $event->getRawOriginal('ends_at');

            $newStart = $event->starts_at->startOfDay()->toDateTimeString();
            $newEnd = $event->ends_at->addDay()->startOfDay()->toDateTimeString();

            if ($originalStart !== $newStart || $originalEnd !== $newEnd) {
                $event->update([
                    'starts_at' => $newStart,
                    'ends_at' => $newEnd,
                ]);

                return true;
            }
        }

        return false;
    }
}
