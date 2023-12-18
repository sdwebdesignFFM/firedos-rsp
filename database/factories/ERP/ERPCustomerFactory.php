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
            'CUSTOMER' => fake()->unique()->numberBetween(100000, 999999),
            'NAME1' => fake()->company(),
            'NAME2' => fake()->companySuffix(),
            'ZIPSTREET' => fake()->streetAddress(),
            'CITY' => fake()->city(),
            'COUNTRY' => fake()->country(),
            'CURRENCY' => fake()->currencyCode(),
        ];
    }
}
