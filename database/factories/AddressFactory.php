<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'street' => fake()->streetAddress,
            'zip_code' => fake()->postcode,
            'city' => fake()->city,
            'state' => fake()->state,
            'country' => fake()->country,
            'phone' => fake()->phoneNumber,
            'email' => fake()->email,
        ];
    }
}
