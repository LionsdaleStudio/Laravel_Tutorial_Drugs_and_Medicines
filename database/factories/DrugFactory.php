<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Drug>
 */
class DrugFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->word(),
            "quantity" => fake()->numberBetween(),
            "price" => fake()->randomFloat(2),
            "synthetic" => fake()->boolean(75),
            "discovered" => fake()->date()
        ];
    }
}
