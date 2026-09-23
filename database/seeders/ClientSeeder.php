<?php

namespace Database\Seeders;

use App\Models\ClientBusiness;
use App\Models\ClientContact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed CRM Demo Client (Internal / not on marquee)
        $apex = ClientBusiness::updateOrCreate(
            ['name' => 'Apex Infra Solutions Private Limited'],
            [
                'email' => 'contact@apexinfra.com',
                'phone' => '+91 98765 43210',
                'website' => 'https://apexinfra.com',
                'address' => 'Gujarat Industrial Development Corporation Industrial Estate, Sector 28, Gandhinagar, Gujarat',
                'notes' => 'Commercial client interested in 2MWp rooftop solar installation under Operational Expenditure mode.',
                'show_on_welcome' => false,
            ]
        );

        ClientContact::firstOrCreate(
            ['client_business_id' => $apex->id, 'email' => 'rajesh.shah@apexinfra.com'],
            [
                'name' => 'Rajesh Shah',
                'phone' => '+91 98765 11223',
                'job_title' => 'Vice President of Operations',
                'notes' => 'Primary technical & commercial decision maker.',
            ]
        );

        // 2. Client Businesses with Logos displayed on Welcome Marquee
        $marqueeClients = [
            ['name' => 'Menon Pistons', 'file' => 'menon-pistons.jpg'],
            ['name' => 'Sanstar', 'file' => 'sanstar.jpg'],
            ['name' => 'Menon Pistons and Rings', 'file' => 'menon-pistons-and-rings.jpg'],
            ['name' => 'Finolex Plasson', 'file' => 'finolex-plasson.jpg'],
            ['name' => 'Precision Camshafts Limited', 'file' => 'precision-camshaft-limited.jpg'],
            ['name' => 'Bajaj Castings', 'file' => 'bajaj-castings.jpg'],
            ['name' => 'Western Coal India', 'file' => 'western-coal-india.jpg'],
            ['name' => 'Mayura Steels', 'file' => 'mayura-steels-private-limited.jpg'],
            ['name' => 'Kasturi Foundry', 'file' => 'kasturi-foundry.jpg'],
            ['name' => 'ADM Joinflex', 'file' => 'adm-joinflex-private-limited.jpg'],
            ['name' => 'Deeksha Exports', 'file' => 'deeksha-exports.jpg'],
            ['name' => 'Castco', 'file' => 'castco.jpg'],
            ['name' => 'KIE Engineering', 'file' => 'kie-engineering.jpg'],
            ['name' => 'KW Polypack', 'file' => 'kw-polypack.jpg'],
            ['name' => 'Litens Automotive', 'file' => 'litens-automotive.jpg'],
            ['name' => 'Jagadeesh Castings', 'file' => 'jagadeesh-castings.jpg'],
            ['name' => 'Ravicam Manufacturing', 'file' => 'ravicam-manufacturing.jpg'],
            ['name' => 'Ravikiran Paper', 'file' => 'ravikiran-paper.jpg'],
            ['name' => 'Samudra Electronics', 'file' => 'samudra-electronics-private-limited.jpg'],
            ['name' => 'Sapre Auto Ancillary', 'file' => 'sapre-auto-ancilary.jpg'],
            ['name' => 'Seinumero Nirman', 'file' => 'seinumero-nirman-private-limited.jpg'],
            ['name' => 'Siddhivinayak Hospital', 'file' => 'siddhivinayak-hospital.jpg'],
            ['name' => 'Sumit Packaging', 'file' => 'sumit-packaging.jpg'],
            ['name' => 'Hotel SSK Solitaire', 'file' => 'hotel-ssk-solitaire.jpg'],
            ['name' => 'MAKS', 'file' => 'maks.png'],
            ['name' => 'Shri Power - SP College', 'file' => 'shri-power-sp-college.png'],
            ['name' => 'Armee', 'file' => 'armee.png'],
            ['name' => 'Vikran', 'file' => 'vikran.png'],
            ['name' => 'JMR', 'file' => 'jmr.png'],
            ['name' => 'Mungi', 'file' => 'mungi.png'],
            ['name' => 'EPIC', 'file' => 'epic.png'],
            ['name' => 'Trent', 'file' => 'trent.png'],
        ];

        $responsiveGenerator = app(ResponsiveImageGenerator::class);

        foreach ($marqueeClients as $data) {
            $client = ClientBusiness::updateOrCreate(
                ['name' => $data['name']],
                [
                    'show_on_welcome' => true,
                ]
            );

            // Locate logo file in temp_images or public assets
            $logoPath = null;
            $candidates = [
                resource_path('temp_images/client-logos/'.$data['file']),
                public_path('images/clients/'.$data['file']),
            ];

            foreach ($candidates as $cand) {
                if (File::exists($cand)) {
                    $logoPath = $cand;
                    break;
                }
            }

            if ($logoPath && $client->getFirstMedia('logo') === null) {
                $media = $client->addMedia($logoPath)
                    ->preservingOriginal()
                    ->withResponsiveImages()
                    ->toMediaCollection('logo');

                $responsiveGenerator->generateResponsiveImages($media);
            }
        }
    }
}
