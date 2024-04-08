<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use App\Models\Invitee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invitation>
 */
class InvitationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calendar_event_id' => CalendarEvent::factory(),
            'invitee_id' => Invitee::factory(),
            'invitation_status' => 'pending',
        ];
    }
}
