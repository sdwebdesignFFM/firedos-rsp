<?php

namespace Database\Factories;

use App\Models\Calendar;
use App\Models\Enums\CalendarEventType;
use App\Models\Enums\CalendarType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CalendarEvent>
 */
class CalendarEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calendar_id' => Calendar::factory(['type' => CalendarType::EVENT]),
            'user_id' => User::factory(),
            'title' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement(CalendarEventType::values()),
            'starts_at' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'ends_at' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'location' => $this->faker->address,
            'link' => $this->faker->url,
            'reminder_time_in_minutes' => $this->faker->numberBetween(0, 60 * 24 * 7),
        ];
    }
}
