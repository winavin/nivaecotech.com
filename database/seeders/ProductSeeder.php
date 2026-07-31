<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete all products
        Schema::disableForeignKeyConstraints();
        Product::query()->delete();
        Schema::enableForeignKeyConstraints();

        $products = [
            [
                'name' => 'Rooftop: New',
                'category' => 'Solar Projects',
                'description' => 'Turnkey solar rooftop EPC solution for commercial and industrial installations.',
                'price' => 45000.00,
                'unit' => 'kWp',
            ],
            [
                'name' => 'Open Access: New',
                'category' => 'Solar Projects',
                'description' => 'Utility scale open access solar park installation service.',
                'price' => 38000.00,
                'unit' => 'kWp',
            ],
            [
                'name' => 'Rooftop: Maintenence',
                'category' => 'Solar Projects',
                'description' => 'Comprehensive rooftop solar operations and maintenance service.',
                'price' => 1200.00,
                'unit' => 'kWp/Year',
            ],
            [
                'name' => 'Open Access: Maintenence',
                'category' => 'Solar Projects',
                'description' => 'Annual operations, preventive maintenance and monitoring for open access solar projects.',
                'price' => 1000.00,
                'unit' => 'kWp/Year',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
