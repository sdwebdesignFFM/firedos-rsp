<?php

namespace Database\Factories\ERP;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Board>
 */
class ERPCustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'customer_id' => strval(fake()->unique()->numberBetween(100000, 999999)),
            'name' => fake()->company(),
            'additional_info' => fake()->companySuffix(),
            'zip_code' => fake()->postcode(),
            'city' => fake()->city(),
            'street' => fake()->streetAddress(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->email(),
            'price_list_type' => fake()->randomElement(['A', 'B', 'C']),
        ];
    }
}
