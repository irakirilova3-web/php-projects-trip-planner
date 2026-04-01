<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transport>
 */
class TransportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'type' => $this->faker->randomElement(['Avion', 'Train', 'Bus', 'Voiture']),
            // 'per_person' : price * people_count ; 'fixed' : prix forfaitaire
            'pricing_type' => $this->faker->randomElement(['per_person', 'fixed']),
            'price' => $this->faker->numberBetween(20, 500),
        ];
    }
}
