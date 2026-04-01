<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Accommodation>
 */
class AccommodationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'title' => $this->faker->company() . ' Hotel',
            'nights' => $this->faker->numberBetween(1, 10),
            'price_per_night' => $this->faker->numberBetween(50, 300),
            'capacity' => $this->faker->numberBetween(1, 5),
        ];
    }
}
