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
            'category_id'=> \App\Models\Category::inRandomOrder()->first()->id ?? 1,
            'name'=>$name = fake()->word(),
            'description'=>fake()->sentence(),
            'stock'=>fake()->numberBetween(0,1000),
            'price'=>$price = fake()->randomFloat(2,50,1000),
            'reference'=>fake()->$name.$price,
            'image_path'=>fake()->imageUrl(),
        ];
    }
}
