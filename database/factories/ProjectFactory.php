<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(array_keys(Project::TYPES));
        $name = match ($type) {
            'capex' => $this->faker->city().' Ground-Mount Solar Park EPC',
            'opex' => $this->faker->company().' Rooftop Solar RESCO Project',
            'maintenance' => 'Annual O&M Services - '.$this->faker->company(),
            default => $this->faker->company().' Solar Project',
        };

        return [
            'code' => 'PRJ-'.strtoupper(Str::random(3)).'-'.$this->faker->unique()->numberBetween(100, 999),
            'name' => $name,
            'slug' => Str::slug($name.'-'.$this->faker->unique()->numberBetween(10, 99)),
            'type' => $type,
            'system_type' => $this->faker->randomElement(array_keys(Project::SYSTEM_TYPES)),
            'client_name' => $this->faker->company(),
            'location' => $this->faker->city().', '.$this->faker->city(),
            'capacity_kwp' => $this->faker->randomElement([250.00, 500.00, 1000.00, 2500.00, 5000.00, 10000.00]),
            'budget' => $this->faker->numberBetween(5000000, 500000000),
            'contract_value' => $this->faker->numberBetween(6000000, 550000000),
            'status' => $this->faker->randomElement(array_keys(Project::STATUSES)),
            'publish_status' => 'published',
            'is_featured' => false,
            'sort_order' => 0,
            'start_date' => now()->subMonths($this->faker->numberBetween(1, 6)),
            'target_completion_date' => now()->addMonths($this->faker->numberBetween(3, 12)),
            'description' => $this->faker->paragraph(),
            'department_id' => null,
            'project_manager_id' => null,
        ];
    }
}
