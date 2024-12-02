<?php

namespace Database\Factories;

use App\Models\Enums\TradeShowRequestMaterialType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TradeShowRequestMaterial>
 */
class TradeShowRequestMaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'type' => fake()->randomElement(TradeShowRequestMaterialType::cases()),
            'material_number' => fake()->unique()->numberBetween(10000000, 99999999),
        ];
    }
}
