<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image'       => 'https://placehold.co/150x150/212529/ffffff?text=Product',
            'name'        => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'price'       => fake()->numberBetween(10000, 500000),
            'stock'       => fake()->numberBetween(1, 100),
        ];
    }
}
