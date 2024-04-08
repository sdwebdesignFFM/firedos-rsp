<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ERPOrderHead>
 */
class ERPOrderHeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'CUSTOMER' => fake()->unique()->name,
            'NAME1' => fake()->name,
            'ADDRESS' => fake()->address,
            'LANGU' => 'EN',
            'COUNTRY' => 'US',
            'ORDERDATE' => fake()->dateTime,
            'COMMENT' => fake()->sentence,
        ];
    }
}
