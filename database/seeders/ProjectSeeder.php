<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $engineeringDept = Department::where('slug', 'research-and-development')->first() ?? Department::first();
        $operationsDept = Department::where('slug', 'operations')->first() ?? Department::first();
        $manager = User::first();

        $sampleProjects = [
            [
                'code' => 'PRJ-CAP-2026-001',
                'name' => 'Gujarat 10MW Ground-Mounted Solar Park Engineering, Procurement, and Construction',
                'type' => 'capex',
                'system_type' => 'solar_park',
                'client_name' => 'Green Energy Corp Private Limited',
                'location' => 'Charanka, Gujarat',
                'capacity_kwp' => 10000.00,
                'budget' => 420000000.00,
                'contract_value' => 480000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-01-15',
                'target_completion_date' => '2026-11-30',
                'description' => 'Full Engineering, Procurement, and Construction execution of a 10MW Direct Current ground-mounted solar photovoltaic power plant including grid transmission line.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-OPX-2026-002',
                'name' => 'Apex Textiles 750kWp Rooftop Solar Power Purchase Agreement',
                'type' => 'opex',
                'system_type' => 'rooftop',
                'client_name' => 'Apex Textiles Industry',
                'location' => 'Surat, Gujarat',
                'capacity_kwp' => 750.00,
                'budget' => 28000000.00,
                'contract_value' => 35000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-03-01',
                'target_completion_date' => '2026-08-15',
                'description' => '25-Year Renewable Energy Service Company / Power Purchase Agreement model rooftop solar installation. Energy generated sold at discounted tariff rate.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-MNT-2026-003',
                'name' => 'Rajasthan Solar Park 25MW Operations & Maintenance Contract',
                'type' => 'maintenance',
                'system_type' => 'ground_mounted',
                'client_name' => 'SunRays Power Ltd',
                'location' => 'Bhadla, Rajasthan',
                'capacity_kwp' => 25000.00,
                'budget' => 12000000.00,
                'contract_value' => 18000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-01-01',
                'target_completion_date' => '2027-12-31',
                'description' => 'Comprehensive annual operations & maintenance contract including preventive maintenance, panel washing, and Supervisory Control and Data Acquisition monitoring.',
                'department_id' => $operationsDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-CAP-2026-004',
                'name' => 'Solapur Floating Solar 2MW Project',
                'type' => 'capex',
                'system_type' => 'floating',
                'client_name' => 'Maharashtra Water Resources Board',
                'location' => 'Solapur, Maharashtra',
                'capacity_kwp' => 2000.00,
                'budget' => 110000000.00,
                'contract_value' => 135000000.00,
                'status' => 'planning',
                'start_date' => '2026-09-01',
                'target_completion_date' => '2027-04-30',
                'description' => 'Floating solar photovoltaic project installation over reservoir water surface to conserve water evaporation and generate renewable power.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-CAP-2026-005',
                'name' => 'Mangalvedha Solar Project',
                'type' => 'capex',
                'system_type' => 'ground_mounted',
                'client_name' => 'MSEDCL Agri Solar Feeder Scheme',
                'location' => 'Mangalvedha, Solapur, Maharashtra',
                'capacity_kwp' => 5000.00,
                'budget' => 210000000.00,
                'contract_value' => 245000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-02-10',
                'target_completion_date' => '2026-10-15',
                'description' => '5MW ground-mounted solar power plant under agricultural feeder solarization program in Mangalvedha.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-CAP-2026-006',
                'name' => 'Sangola I Solar Project',
                'type' => 'capex',
                'system_type' => 'solar_park',
                'client_name' => 'Solapur Solar Energy Private Limited',
                'location' => 'Sangola, Solapur, Maharashtra',
                'capacity_kwp' => 10000.00,
                'budget' => 410000000.00,
                'contract_value' => 470000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-01-20',
                'target_completion_date' => '2026-12-20',
                'description' => 'Phase I 10MW utility scale ground mounted solar park turnkey Engineering, Procurement, and Construction execution near Sangola sub-station.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-OPX-2026-007',
                'name' => 'Sangola II Solar Project',
                'type' => 'opex',
                'system_type' => 'ground_mounted',
                'client_name' => 'Western Renewable RESCO Infra',
                'location' => 'Sangola, Solapur, Maharashtra',
                'capacity_kwp' => 12000.00,
                'budget' => 450000000.00,
                'contract_value' => 520000000.00,
                'status' => 'planning',
                'start_date' => '2026-05-01',
                'target_completion_date' => '2027-03-31',
                'description' => 'Phase II 12MW Operational Expenditure model solar power generation facility delivering clean power under long-term Power Purchase Agreement.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-CAP-2026-008',
                'name' => 'Kargani Solar Project',
                'type' => 'capex',
                'system_type' => 'ground_mounted',
                'client_name' => 'Sangli Agri Power Infra',
                'location' => 'Kargani, Atpadi, Sangli, Maharashtra',
                'capacity_kwp' => 3000.00,
                'budget' => 125000000.00,
                'contract_value' => 148000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-03-15',
                'target_completion_date' => '2026-09-30',
                'description' => '3MW ground-mounted solar grid installation at Kargani village powering regional agricultural water pumps.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-MNT-2026-009',
                'name' => 'Kandalgaon Solapur Solar Project',
                'type' => 'maintenance',
                'system_type' => 'solar_park',
                'client_name' => 'Solapur Clean Power Operations',
                'location' => 'Kandalgaon, Solapur, Maharashtra',
                'capacity_kwp' => 15000.00,
                'budget' => 8500000.00,
                'contract_value' => 14000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-01-01',
                'target_completion_date' => '2028-12-31',
                'description' => 'Annual Operations & Maintenance contract covering 15MW solar park in Kandalgaon including panel cleaning, inverter servicing, and Performance Ratio optimization.',
                'department_id' => $operationsDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-OPX-2026-010',
                'name' => 'Auj Mandrup Solar Project',
                'type' => 'opex',
                'system_type' => 'ground_mounted',
                'client_name' => 'Mandrup Solar Energy Power Purchase Agreement',
                'location' => 'Auj, Mandrup, Solapur, Maharashtra',
                'capacity_kwp' => 4000.00,
                'budget' => 160000000.00,
                'contract_value' => 190000000.00,
                'status' => 'in_progress',
                'start_date' => '2026-02-01',
                'target_completion_date' => '2026-11-15',
                'description' => '4MW Operational Expenditure solar project supplying solar power under group captive tariff structure.',
                'department_id' => $engineeringDept?->id,
                'project_manager_id' => $manager?->id,
            ],
            [
                'code' => 'PRJ-MNT-2026-011',
                'name' => 'Atpadi Solar Project',
                'type' => 'maintenance',
                'system_type' => 'ground_mounted',
                'client_name' => 'Sangli Solar Infra Services',
                'location' => 'Atpadi, Sangli, Maharashtra',
                'capacity_kwp' => 8000.00,
                'budget' => 5000000.00,
                'contract_value' => 8500000.00,
                'status' => 'in_progress',
                'start_date' => '2026-01-01',
                'target_completion_date' => '2027-12-31',
                'description' => '8MW Operations & Maintenance service contract with 24x7 Supervisory Control and Data Acquisition monitoring, thermography inspection, and preventive plant maintenance.',
                'department_id' => $operationsDept?->id,
                'project_manager_id' => $manager?->id,
            ],
        ];

        $rooftopTeam = Team::where('name', 'Rooftop Solar Sales Team')->first();
        $openAccessTeam = Team::where('name', 'Open Access Sales Team')->first();
        $epcTeam = Team::where('name', 'Solar EPC & Execution Team')->first();
        $omTeam = Team::where('name', 'Solar Operations & Maintenance Team')->first();

        foreach ($sampleProjects as $projectData) {
            $project = Project::updateOrCreate(
                ['code' => $projectData['code']],
                $projectData
            );

            // Connect team(s) with project based on project type & system_type
            $teamIds = [];

            if ($project->type === 'maintenance') {
                if ($omTeam) {
                    $teamIds[$omTeam->id] = ['start_date' => $project->start_date];
                }
            } else {
                if ($project->system_type === 'rooftop') {
                    if ($rooftopTeam) {
                        $teamIds[$rooftopTeam->id] = ['start_date' => $project->start_date];
                    }
                } else {
                    if ($openAccessTeam) {
                        $teamIds[$openAccessTeam->id] = ['start_date' => $project->start_date];
                    }
                }

                if ($epcTeam) {
                    $teamIds[$epcTeam->id] = ['start_date' => $project->start_date];
                }
            }

            if (! empty($teamIds)) {
                $project->teams()->sync($teamIds);
            }
        }
    }
}
