<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\Enums\LocaleType;
use App\Models\Enums\StickyNoteType;
use App\Models\StickyNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StickyNote>
 */
class StickyNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'board_id' => Board::factory(),
            'user_id' => User::factory(),
            'locale' => $this->faker->randomElement(LocaleType::values()),
            'type' => $this->faker->randomElement(StickyNoteType::values()),
            'title' => $this->faker->sentence,
            'body' => $this->faker->paragraph,
            'is_pinned' => false,
            'color' => $this->faker->hexColor,
            'verified_at' => $this->faker->dateTime,
            'is_public' => false,
        ];
    }

    public function verified()
    {
        return $this->state(function (array $attributes) {
            return [
                'verified_at' => now(),
            ];
        });
    }

    public function hasParent()
    {
        return $this->state(function (array $attributes) {
            return [
                'parent_id' => StickyNote::factory(),
            ];
        });
    }

    public function isPinned()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_pinned' => true,
            ];
        });
    }

    public function isPublic()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_public' => true,
            ];
        });
    }
}
