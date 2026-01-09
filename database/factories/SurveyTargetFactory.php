<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Organization;
use App\Models\Survey;
use App\Models\SurveyTarget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SurveyTarget>
 */
class SurveyTargetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'survey_id' => Survey::factory(),
            'targetable_type' => User::class,
            'targetable_id' => User::factory(),
        ];
    }

    public function forUser(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'targetable_type' => User::class,
            'targetable_id' => $user?->id ?? User::factory(),
        ]);
    }

    public function forGroup(?Group $group = null): static
    {
        return $this->state(fn (array $attributes) => [
            'targetable_type' => Group::class,
            'targetable_id' => $group?->id ?? Group::factory(),
        ]);
    }

    public function forOrganization(?Organization $organization = null): static
    {
        return $this->state(fn (array $attributes) => [
            'targetable_type' => Organization::class,
            'targetable_id' => $organization?->id ?? Organization::factory(),
        ]);
    }
}
