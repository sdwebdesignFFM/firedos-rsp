<?php

namespace Database\Factories;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\File>
 */
class FileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'folder_id' => Folder::factory(),
            'owner_id' => User::factory(),
            'name' => $this->faker->word,
            'size' => $this->faker->numberBetween(1, 1000000),
            'mime_type' => $this->faker->mimeType,
            'extension' => $this->faker->fileExtension,
            'path' => $this->faker->word . '.' . $this->faker->fileExtension,
        ];
    }
}
