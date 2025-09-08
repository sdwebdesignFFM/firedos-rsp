<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ERP\ERPProject>
 */
class ERPProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'CLIENT' => $this->faker->randomNumber(6),
            'PRONUM' => $this->faker->unique()->randomNumber(6),
            'TITEL' => $this->faker->sentence(3),
            'CONTACTNUM' => $this->faker->randomNumber(6),
            'STATUS' => $this->faker->randomElement(['Anfrage', 'Angebot', 'Auftrag', 'Abgebrochen', 'Verloren', 'Gewonnen']),
            'PHASE' => $this->faker->randomElement(['Planung', 'Entwicklung', 'Umsetzung', 'Abgeschlossen']),
            'PROSTART' => $this->faker->date(),
            'PROBABILITY' => $this->faker->numberBetween(0, 100),
            'CCOUNTRY' => $this->faker->countryCode(),
            'COUNTRY' => $this->faker->country(),
            'INFORMATION' => $this->faker->text(200),
            'VOLUME' => $this->faker->numberBetween(1000, 100000),
            'CREATEDBY' => $this->faker->name(),
            'CREATEDAT' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'CHANGEDBY' => $this->faker->name(),
            'CHANGEDAT' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'PROJECTNUMBER' => $this->faker->randomNumber(6),
            'RELATION_ID' => $this->faker->randomNumber(6),
            'WONLOST' => $this->faker->randomElement([0, 1]),
            'INFO2' => $this->faker->text(100),
            'SPPROTECT' => $this->faker->boolean(),
            'ISSPPROTECT' => $this->faker->boolean(),
            'COMPANY' => $this->faker->company(),
            'ISDELETE' => false,
        ];
    }
}
