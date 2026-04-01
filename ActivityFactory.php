<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'title' => $this->faker->sentence(3),
            'day' => $this->faker->dateTimeBetween('now', '+2 months'),
            'duration_minutes' => $this->faker->numberBetween(30, 180),
            'price_per_person' => $this->faker->numberBetween(10, 100),
        ];
    }
}
