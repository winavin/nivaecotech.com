<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Solar Parks',
            'Rooftop EPC',
            'Policy & Regulations',
            'O&M Insights',
            'Clean Energy Financing',
            'Storage & Innovation',
        ];

        $titles = [
            'Maximizing Solar ROI for Commercial & Industrial Facilities in India',
            'Grid Parity and the Future of Open Access Solar Parks in Maharashtra',
            'Preventive O&M Strategies for 99.5% Solar Plant Uptime and PR Boost',
            'Understanding DISCOM Net Metering Guidelines & Subsidy Frameworks',
            'Battery Energy Storage Systems (BESS): The Next Frontier for Utility Scale Solar',
            'Solar Park Land Acquisition & Regulatory Clearance Roadmap',
            'High-Efficiency Bifacial Solar Modules: Performance in Indian Climates',
            'Financing Large-Scale Solar Projects: Debt Structuring and Green Bonds',
        ];

        $title = fake()->unique()->randomElement($titles) ?? fake()->sentence(6);

        $content = fake()->paragraphs(3, true);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'category' => fake()->randomElement($categories),
            'excerpt' => fake()->paragraph(2),
            'content' => $content,
            'featured_image' => 'https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
            'status' => 'published',
            'is_featured' => fake()->boolean(30),
            'show_on_home' => fake()->boolean(40),
            'tags' => ['Solar EPC', 'Renewable Energy', 'Sustainability', 'Green Tech'],
            'reading_time' => fake()->numberBetween(3, 8),
            'views_count' => fake()->numberBetween(50, 2400),
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'meta_title' => $title.' | Niva Ecotech Insights',
            'meta_description' => fake()->sentence(15),
        ];
    }

    /**
     * Indicate that the blog post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
            'show_on_home' => false,
        ]);
    }

    /**
     * Indicate that the blog post should be displayed on the homepage.
     */
    public function onHome(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'show_on_home' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 10)),
        ]);
    }
}
