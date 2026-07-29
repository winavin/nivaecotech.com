<?php

namespace Database\Factories;

use App\Models\Position;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Position>
 */
class PositionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->jobTitle(),
            'department_id' => null,
            'role_id' => Role::factory(),
            'parent_position_id' => null,
        ];
    }
}
