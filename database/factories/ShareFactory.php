<?php

namespace Database\Factories;

use App\Models\Enums\SharePermissionType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Share>
 */
class ShareFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'file_id' => null,
            'folder_id' => null,
            'owner_id' => User::factory(),
            'group_id' => null,
            'shared_with_id' => null,
            'external_user_id' => null,
            'permission' => $this->faker->randomElement(SharePermissionType::values()),
            'token' => null,
            'expires_at' => null,
        ];
    }
}
