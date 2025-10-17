<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CalendarEventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'calendar_id' => $this->calendar_id,
            'user_id' => $this->user_id,
            'creator' => $this->whenLoaded('creator', fn () => new EventCreatorResource($this->creator)),
            'invitees' => $this->whenLoaded('invitees', fn () => InviteeResource::collection($this->invitees), []),
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'is_full_day' => $this->is_full_day,
            'location' => $this->location,
            'link' => $this->link,
            'reminder_time_in_minutes' => $this->reminder_time_in_minutes,
            'timezone' => $this->timezone,
            'approval_status' => $this->approval_status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
