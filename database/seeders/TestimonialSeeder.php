<?php

namespace Database\Seeders;

use App\Models\ClientBusiness;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $businessMap = [
            'Menon Pistons Ltd.' => 'Menon Pistons',
            'Sanstar Ltd.' => 'Sanstar',
            'Precision Camshafts Limited' => 'Precision Camshafts Limited',
            'Mayura Steels Pvt. Ltd.' => 'Mayura Steels',
            'Siddhivinayak Hospital' => 'Siddhivinayak Hospital',
            'Menon Piston Rings Pvt. Ltd.' => 'Menon Pistons and Rings',
            'Finolex Plasson Industries' => 'Finolex Plasson',
            'Kasturi Foundry' => 'Kasturi Foundry',
            'Deeksha Exports Pvt. Ltd.' => 'Deeksha Exports',
        ];

        $testimonials = [
            // Row 1 Testimonials
            [
                'quote' => 'Niva Ecotech executed our multi-megawatt captive solar park ahead of schedule with flawless grid synchronization. Their engineering rigor reduced our overall energy tariffs by over 40%.',
                'author' => 'Amit Deshpande',
                'role' => 'Vice President',
                'company' => 'Menon Pistons Ltd.',
                'initials' => 'AD',
                'logo' => 'menon-pistons.jpg',
                'tag' => '4.8 MW Captive Park',
                'metric' => '42% Tariff Cut',
                'rating' => 5,
                'row' => 1,
                'sort_order' => 1,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'Transitioning our continuous processing facilities to clean solar power was seamless. Niva’s end-to-end liaisoning with MSEDCL and high-efficiency module engineering exceeded all yield targets.',
                'author' => 'Sambhav Chowdhary',
                'role' => 'Managing Director',
                'company' => 'Sanstar Ltd.',
                'initials' => 'SC',
                'logo' => 'sanstar.jpg',
                'tag' => 'Open Access Solar',
                'metric' => '6.2 GWh Annual Yield',
                'rating' => 5,
                'row' => 1,
                'sort_order' => 2,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'Their turnkey EPC expertise for heavy industrial rooftop solar is unmatched. The customized mounting structures and BESS integration delivered rock-solid stability for our manufacturing lines.',
                'author' => 'Ravindra Joshi',
                'role' => 'Director & CFO',
                'company' => 'Precision Camshafts Limited',
                'initials' => 'RJ',
                'logo' => 'precision-camshaft-limited.jpg',
                'tag' => 'Rooftop EPC + BESS',
                'metric' => 'Zero Grid Downtime',
                'rating' => 5,
                'row' => 1,
                'sort_order' => 3,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'Niva Ecotech’s proactive regulatory approvals and robust string inverter configuration gave us immediate financial ROI and full carbon footprint reduction across our steel plants.',
                'author' => 'Chandrashekhar Dolli',
                'role' => 'Managing Director',
                'company' => 'Mayura Steels Pvt. Ltd.',
                'initials' => 'CD',
                'logo' => 'mayura-steels-private-limited.jpg',
                'tag' => '2.5 MW Ground Mount',
                'metric' => '100% Green Compliance',
                'rating' => 5,
                'row' => 1,
                'sort_order' => 4,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'Healthcare requires zero power interruptions. Niva Ecotech engineered a bespoke rooftop solar system with smart hybrid storage that powers our critical care facilities sustainably.',
                'author' => 'Dr. Rahul Shinde',
                'role' => 'Director',
                'company' => 'Siddhivinayak Hospital',
                'initials' => 'RS',
                'logo' => 'siddhivinayak-hospital.jpg',
                'tag' => 'Healthcare Solar + Storage',
                'metric' => '24/7 Clean Power',
                'rating' => 5,
                'row' => 1,
                'sort_order' => 5,
                'is_active' => true,
                'status' => 'published',
            ],

            // Row 2 Testimonials
            [
                'quote' => 'The rooftop solar installation engineered by Niva Ecotech delivered remarkable generation efficiency from day one. Their structural engineering and safety protocols on our industrial shed were exemplary.',
                'author' => 'Milind Dhopeshwarkar',
                'role' => 'Vice President',
                'company' => 'Menon Piston Rings Pvt. Ltd.',
                'initials' => 'MD',
                'logo' => 'menon-pistons-and-rings.jpg',
                'tag' => '2.0 MW Captive Rooftop',
                'metric' => '99.2% Plant Uptime',
                'rating' => 5,
                'row' => 2,
                'sort_order' => 6,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'The technical precision and safety standards exhibited during our 3.2 MW open-access project set a benchmark. They are our trusted long-term partner for all clean energy expansion across India.',
                'author' => 'Vijay Jadhav',
                'role' => 'Director - Operations',
                'company' => 'Finolex Plasson Industries',
                'initials' => 'VJ',
                'logo' => 'finolex-plasson.jpg',
                'tag' => '3.2 MW Open Access',
                'metric' => 'Fast-Track Clearance',
                'rating' => 5,
                'row' => 2,
                'sort_order' => 7,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'From land topography assessment and HT line approvals to Tier-1 inverter commissioning, Niva’s team proved to be true renewable energy leaders. Our power costs dropped drastically within 90 days.',
                'author' => 'Niraj Zanwar',
                'role' => 'Managing Director',
                'company' => 'Kasturi Foundry',
                'initials' => 'NZ',
                'logo' => 'kasturi-foundry.jpg',
                'tag' => 'Heavy Foundry Solar',
                'metric' => '38% Power Cost Cut',
                'rating' => 5,
                'row' => 2,
                'sort_order' => 8,
                'is_active' => true,
                'status' => 'published',
            ],
            [
                'quote' => 'Our manufacturing operations demand sustainable and cost-effective power. Niva Ecotech’s rooftop solar solutions enabled us to achieve our clean energy goals while drastically lowering operating costs.',
                'author' => 'Dhananjay Shedbale',
                'role' => 'Director',
                'company' => 'Deeksha Exports Pvt. Ltd.',
                'initials' => 'DS',
                'logo' => 'deeksha-exports.jpg',
                'tag' => 'Industrial Rooftop EPC',
                'metric' => '35% OPEX Savings',
                'rating' => 5,
                'row' => 2,
                'sort_order' => 9,
                'is_active' => true,
                'status' => 'published',
            ],
        ];

        foreach ($testimonials as $data) {
            $businessName = $businessMap[$data['company']] ?? $data['company'];
            $clientBusiness = ClientBusiness::where('name', $businessName)->first();
            if ($clientBusiness) {
                $data['client_business_id'] = $clientBusiness->id;
            }

            Testimonial::updateOrCreate(
                ['company' => $data['company'], 'author' => $data['author']],
                $data
            );
        }
    }
}
