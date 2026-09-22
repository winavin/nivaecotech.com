<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CleanProjectSeeder::class,
            DepartmentSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            PositionSeeder::class,
            ProductSeeder::class,
            PipelineSeeder::class,
            TeamSeeder::class,
            ClientSeeder::class,
            ProjectSeeder::class,
            ProjectUserPositionSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
            PortfolioProjectSeeder::class,
            CleanTempImagesSeeder::class,
        ]);
    }
}
