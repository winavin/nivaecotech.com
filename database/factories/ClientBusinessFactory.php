<?php

namespace Database\Factories;

use App\Models\ClientBusiness;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientBusiness>
 */
class ClientBusinessFactory extends Factory
{
    protected $model = ClientBusiness::class;

    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'name' => $this->faker->company().' Private Limited',
            'email' => $this->faker->unique()->companyEmail(),
            'phone' => $this->faker->phoneNumber(),
            'website' => $this->faker->url(),
            'address' => $this->faker->address(),
            'notes' => $this->faker->sentence(),
            'show_on_welcome' => false,
        ];
    }

    /**
     * Indicate that the client business should be displayed on the welcome page.
     */
    public function showOnWelcome(): static
    {
        return $this->state(fn (array $attributes) => [
            'show_on_welcome' => true,
        ]);
    }
}
