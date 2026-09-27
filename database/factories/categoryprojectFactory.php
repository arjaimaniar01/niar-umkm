<?php

namespace Database\Factories;

use App\Models\categoryproject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<categoryproject>
 */
class categoryprojectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'slug' => fake()->slug(),
        ];
    }
}
