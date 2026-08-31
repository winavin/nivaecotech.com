<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = implode(' ', (array) $this->faker->words(3)).' Solar Module';

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name.'-'.$this->faker->unique()->numberBetween(100, 999)),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 500, 500000),
            'unit' => $this->faker->randomElement(['Module', 'Unit', 'kWp', 'Set']),
        ];
    }
}
