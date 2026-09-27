<?php

namespace Database\Factories;

use App\Models\project;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\categoryproject;
/**
 * @extends Factory<project>
 */
class projectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'image' => fake()->imageUrl(),
            'category_project_id' => categoryproject::factory(),
            'link' => fake()->url(),
    
        ];
    }
}
