<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true), // Contoh: "Kopi Arabika"
            'description' => fake()->sentence(8),       // Deskripsi acak
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
