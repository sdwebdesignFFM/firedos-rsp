<?php

namespace Database\Factories;

use App\Models\Enums\CalendarType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Calendar>
 */
class CalendarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $title = $this->faker->words(3, true),
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement(CalendarType::values()),
        ];
    }
}
