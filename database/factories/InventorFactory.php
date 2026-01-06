<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventor>
 */
class InventorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sex = random_int(0,1);

        return [
            "name" => $sex == 0? fake()->name("male") : fake()->name("female") ,
            "birthdate" => fake()->date(),
            "sex" => $sex,
            "age" => fake()->numberBetween(20, 105),
            "email" => fake()->companyEmail()
        ];
    }
}
