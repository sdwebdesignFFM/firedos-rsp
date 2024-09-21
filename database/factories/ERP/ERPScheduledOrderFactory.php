<?php

namespace Database\Factories\ERP;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ERPScheduledOrder>
 */
class ERPScheduledOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_number' => $this->faker->numberBetween(10000000, 99999999),
            'document_type' => $this->faker->numberBetween(10, 99),
            'valid_from' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'customer_id' => $this->faker->numberBetween(10000000, 99999999),
            'total_amount' => $this->faker->randomFloat(2, 100, 1000),
            'country' => $this->faker->country,
            'sales_department' => $this->faker->numberBetween(100, 999),
            'department_name' => $this->faker->company,
            'contact_number' => $this->faker->phoneNumber,
            'email' => $this->faker->email,
        ];
    }
}
