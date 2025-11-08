<?php

namespace App\Rules;

use App\Models\CalendarEvent;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueCalendarEvent implements ValidationRule
{
    public function __construct(
        protected int $calendarId,
        protected string $startsAt,
        protected ?int $eventId = null
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = CalendarEvent::where('calendar_id', $this->calendarId)
            ->where('title', $value)
            ->where('starts_at', $this->startsAt);

        if ($this->eventId) {
            $query->where('id', '!=', $this->eventId);
        }

        if ($query->exists()) {
            $fail('An event with this title and start time already exists.');
        }
    }
}
