<?php

namespace Database\Factories;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Folder>
 */
class FolderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
        ];
    }

    public function configure()
    {
        return $this->afterMaking(function (Folder $folder) {
            if (! isset($folder->parent_id) && ! isset($folder->owner_id)) {
                $user = User::factory()->create();
                $folder->owner_id = $user->id;
                $folder->parent_id = $user->getRootFolder()->id;

                return;
            }

            if (! isset($folder->owner_id) && isset($folder->parent_id)) {
                $folder->owner_id = $folder->parent->owner_id;

                return;
            }
        });
    }
}
