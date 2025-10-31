<?php

namespace App\Actions;

use App\DTO\EventRequestDto;
use App\Models\CalendarEvent;
use App\Models\Group;
use App\Models\Invitee;
use Illuminate\Support\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class HandleEventParticipants
{
    use AsAction;

    private CalendarEvent $event;

    private Collection $selectedParticipants;

    private Collection $existingParticipants;

    public function handle(CalendarEvent $event, EventRequestDto $data)
    {
        $this->event = $event;

        $this->existingParticipants = $event->invitees->pluck('email');
        $this->collectSelectedParticipantsFrom($data);

        if ($this->selectedParticipants->isEmpty()) {
            $event->invitees()->delete();
        }

        $this->removeParticipants();

        $this->informExistingParticipantsAboutChanges();

        $this->inviteNewParticipants();
    }

    public function collectSelectedParticipantsFrom(EventRequestDto $data): void
    {
        if ($data->selectedGroups) {
            $groupParticipants = Group::find($data->selectedGroups)
                ->flatMap(fn ($group) => $group->users)->pluck('email');
        }

        $this->selectedParticipants = collect($data->selectedParticipants)
            ->merge($groupParticipants ?? collect())
            ->unique();
    }

    private function removeParticipants()
    {
        $this->existingParticipants->diff($this->selectedParticipants)
            ->each(function ($participant) {
                $this->event->invitees()->detach(Invitee::where('email', $participant)->first());
            });
    }

    private function informExistingParticipantsAboutChanges()
    {
        if ($this->event->wasChanged()) {
            $this->event->invitees->each(function ($invitee) {
                $this->event->informAboutChanges($invitee->email);
            });
        }
    }

    private function inviteNewParticipants()
    {
        $this->selectedParticipants->diff($this->existingParticipants)
            ->each(fn ($participant) => $this->event->invite($participant));
    }
}
