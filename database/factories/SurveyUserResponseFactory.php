<?php

namespace Database\Factories;

use App\Models\Enums\SurveyResponseStatus;
use App\Models\Survey;
use App\Models\SurveyUserResponse;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SurveyUserResponse>
 */
class SurveyUserResponseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'survey_id' => Survey::factory(),
            'user_id' => User::factory(),
            'status' => SurveyResponseStatus::Pending,
            'display_count' => 0,
            'remind_at' => null,
            'completed_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SurveyResponseStatus::Pending,
        ]);
    }

    public function participated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SurveyResponseStatus::Participated,
            'completed_at' => now(),
        ]);
    }

    public function declined(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SurveyResponseStatus::Declined,
        ]);
    }

    public function remindLater(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SurveyResponseStatus::RemindLater,
            'remind_at' => now()->addHour(),
            'display_count' => 1,
        ]);
    }

    public function readyForReminder(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SurveyResponseStatus::RemindLater,
            'remind_at' => now()->subMinute(),
            'display_count' => 1,
        ]);
    }

    public function maxDisplaysReached(int $maxDisplays = 3): static
    {
        return $this->state(fn (array $attributes) => [
            'display_count' => $maxDisplays,
        ]);
    }
}
