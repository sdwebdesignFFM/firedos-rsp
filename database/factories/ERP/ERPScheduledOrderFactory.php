<?php

namespace Database\Factories\ERP;

use App\Models\Enums\ERPScheduledOrderStatus;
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
            'DOCCON' => $this->faker->numberBetween(10000000, 99999999),
            'DOCTYPE' => $this->faker->numberBetween(10, 99),
            'DOCNUM' => $this->faker->numberBetween(10000000, 99999999),
            'VALIDFROM' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'CUSTOMER' => $this->faker->numberBetween(10000000, 99999999),
            'ORDSTAT' => $this->faker->randomElement(ERPScheduledOrderStatus::cases()),
            'GRANDTOTAL' => $this->faker->randomFloat(2, 100, 1000),
            'COUNTRY' => $this->faker->countryCode(),
            'SALDEPT' => $this->faker->numberBetween(100, 999),
            'DEPTNAME' => $this->faker->company,
            'CONTACTNUM' => $this->faker->phoneNumber,
            'EMAIL' => $this->faker->email,
        ];
    }
}
