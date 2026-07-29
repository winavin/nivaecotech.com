<?php

namespace Database\Seeders;

use App\Models\ClientBusiness;
use App\Models\ClientContact;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = ClientBusiness::firstOrCreate(
            ['name' => 'Apex Infra Solutions Private Limited'],
            [
                'email' => 'contact@apexinfra.com',
                'phone' => '+91 98765 43210',
                'website' => 'https://apexinfra.com',
                'address' => 'Gujarat Industrial Development Corporation Industrial Estate, Sector 28, Gandhinagar, Gujarat',
                'notes' => 'Commercial client interested in 2MWp rooftop solar installation under Operational Expenditure mode.',
            ]
        );

        ClientContact::firstOrCreate(
            ['client_business_id' => $client->id, 'email' => 'rajesh.shah@apexinfra.com'],
            [
                'name' => 'Rajesh Shah',
                'phone' => '+91 98765 11223',
                'job_title' => 'Vice President of Operations',
                'notes' => 'Primary technical & commercial decision maker.',
            ]
        );
    }
}
