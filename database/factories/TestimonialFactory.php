<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $author = fake()->name();
        $parts = explode(' ', $author);
        $initials = count($parts) > 1
            ? strtoupper(substr($parts[0], 0, 1).substr(end($parts), 0, 1))
            : strtoupper(substr($author, 0, 2));

        return [
            'author' => $author,
            'role' => fake()->jobTitle(),
            'company' => fake()->company(),
            'quote' => fake()->paragraph(),
            'tag' => fake()->randomElement(['Rooftop EPC', 'Open Access Solar', '3.2 MW Ground Mount', 'Healthcare Solar', 'Captive Park']),
            'metric' => fake()->randomElement(['40% Tariff Cut', 'Zero Grid Downtime', '6.2 GWh Annual Yield', '99.2% Plant Uptime']),
            'initials' => $initials,
            'logo' => 'menon-pistons.jpg',
            'rating' => 5,
            'row' => fake()->randomElement([1, 2]),
            'sort_order' => fake()->numberBetween(0, 50),
            'is_active' => true,
            'status' => 'published',
        ];
    }

    /**
     * State for inactive testimonial.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * State for draft testimonial.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * State for published testimonial.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }
}
