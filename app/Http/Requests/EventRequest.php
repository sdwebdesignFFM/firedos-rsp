<?php

namespace App\Http\Requests;

use App\DTO\EventRequestDto;
use App\Models\Enums\CalendarEventType;
use App\Rules\UniqueCalendarEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $calendarId = $this->route('calendar')?->id;
        $eventId = $this->route('event')?->id;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                new UniqueCalendarEvent(
                    calendarId: $calendarId,
                    startsAt: $this->input('starts_at'),
                    eventId: $eventId
                ),
            ],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', new Enum(CalendarEventType::class)],
            'is_full_day' => ['required', 'boolean'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required_unless:is_full_day,true', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255', 'url'],
            'reminder_time_in_minutes' => ['nullable', 'integer'],
            'timezone' => ['nullable', 'string', 'timezone'],

            'selectedParticipants' => ['nullable', 'array'],
            'selectedParticipants.*' => ['required', 'string', 'email'],
            'selectedGroups' => ['nullable', 'array'],
            'selectedGroups.*' => ['required', 'integer', 'exists:groups,id'],
        ];
    }

    public function toDto(): EventRequestDto
    {
        return new EventRequestDto(
            title: $this->validated('title'),
            description: $this->validated('description'),
            type: CalendarEventType::from($this->validated('type')),
            isFullDay: $this->validated('is_full_day'),
            startsAt: $this->validated('starts_at'),
            endsAt: $this->validated('ends_at'),
            location: $this->validated('location'),
            link: $this->validated('link'),
            reminderTimeInMinutes: $this->validated('reminder_time_in_minutes'),
            timezone: $this->validated('timezone'),
            selectedParticipants: $this->validated('selectedParticipants'),
            selectedGroups: $this->validated('selectedGroups'),
        );
    }
}
