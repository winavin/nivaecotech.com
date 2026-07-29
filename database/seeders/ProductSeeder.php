<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Monocrystalline Solar Modules (550Wp)',
                'description' => 'High-efficiency Tier 1 Photovoltaic solar modules suitable for commercial and utility-scale installations.',
                'price' => 14500.00,
                'unit' => 'Module',
            ],
            [
                'name' => 'Grid-Tied Central Inverter 100kW',
                'description' => 'Industrial string/central solar inverter with Maximum Power Point Tracking and cloud monitoring capability.',
                'price' => 380000.00,
                'unit' => 'Unit',
            ],
            [
                'name' => 'Ground Mount Aluminium Structure',
                'description' => 'Pre-galvanized high strength structural mounting system with wind resistance up to 170 km/h.',
                'price' => 4500.00,
                'unit' => 'kWp',
            ],
            [
                'name' => 'Turnkey Solar Engineering, Procurement, and Construction Service',
                'description' => 'Complete design, engineering, procurement, installation, and commissioning service.',
                'price' => 42000.00,
                'unit' => 'kWp',
            ],
            [
                'name' => 'Annual Operations & Maintenance',
                'description' => 'Comprehensive annual maintenance, module cleaning, electrical audits, and inverter servicing.',
                'price' => 1200.00,
                'unit' => 'kWp/Year',
            ],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(['name' => $p['name']], $p);
        }
    }
}
