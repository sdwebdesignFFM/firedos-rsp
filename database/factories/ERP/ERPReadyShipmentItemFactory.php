<?php

namespace Database\Factories\ERP;

use App\Models\ERP\ERPScheduledOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ERPReadyShipmentItem>
 */
class ERPReadyShipmentItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'erp_scheduled_order_id' => ERPScheduledOrder::factory(),
            'customer_id' => fake()->numberBetween(10000000, 99999999),
            'item_number' => fake()->numberBetween(10000000, 99999999),
            'item_type' => fake()->numberBetween(10, 99),
            'material_code' => fake()->numberBetween(10000000, 99999999),
            'material_description' => fake()->sentence,
            'quantity' => fake()->numberBetween(100, 999),
            'open_quantity' => fake()->numberBetween(100, 999),
            'quantity_unit' => fake()->word,
            'desired_delivery_date' => fake()->date(),
        ];
    }
}
