<?php

namespace App\DTO;

use App\Models\Enums\CalendarEventType;

class EventRequestDto
{
    public function __construct(
        public string $title,
        public ?string $description,
        public CalendarEventType $type,
        public bool $isFullDay,
        public string $startsAt,
        public string $endsAt,
        public ?string $location,
        public ?string $link,
        public ?int $reminderTimeInMinutes,
        public ?string $timezone,
        public ?array $selectedGroups = null,
        public ?array $selectedParticipants = null,
    ) {}
}
