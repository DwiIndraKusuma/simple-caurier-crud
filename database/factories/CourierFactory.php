<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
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
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->unique()->safeEmail(),
            'level' => fake()->numberBetween(1, 5),
            'vehicle_type' => fake()->randomElement(['Motor', 'Mobil']),
            'license_plate' => fake()->bothify('??##??'),
            'registered_at' => fake()->date(),
        ];
    }
}
