<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ERPProduct>
 */
class ERPProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'MATERIAL' => $this->faker->word,
            'PCUNIT' => $this->faker->word,
            'STEXT' => $this->faker->word,
            'LTEXT' => $this->faker->word,
            'PACKPRICE' => $this->faker->randomNumber(2),
            'MATCOND' => $this->faker->word,
        ];
    }
}
