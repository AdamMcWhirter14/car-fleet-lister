<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product'  => fake()->words(2, true),
            'category' => fake()->randomElement(['Economy', 'SUV', 'Luxury', 'Compact']),
            'quantity' => fake()->numberBetween(1, 20),
            'price'    => fake()->numberBetween(30, 200),
        ];
    }
}