<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'title' => fake()->sentence(),
        'body' => fake()->paragraph(),
        // This picks a random ID from the categories you just seeded
        'category_id' => \App\Models\Category::inRandomOrder()->first()->id ?? 1,
    ];
    }
}
