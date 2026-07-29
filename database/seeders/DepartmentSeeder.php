<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Management',
                'description' => 'Executive leadership, overall organization strategy, and high-level decision making.',
            ],
            [
                'name' => 'Marketing',
                'description' => 'Brand management, lead generation, market research, and solar marketing campaigns.',
            ],
            [
                'name' => 'Sales',
                'description' => 'Client acquisition, commercial & industrial solar Power Purchase Agreement sales, and Engineering, Procurement, and Construction contracts.',
            ],
            [
                'name' => 'Operations',
                'description' => 'Solar park Engineering, Procurement, and Construction execution, site logistics, installation, and Operations & Maintenance operations.',
            ],
            [
                'name' => 'Research and Development',
                'description' => 'Solar Photovoltaic tech research, efficiency optimization, battery storage integration, and microgrids.',
            ],
            [
                'name' => 'Bookkeeping',
                'description' => 'Financial accounting, invoicing, project budgeting, payroll, and audit compliance.',
            ],
            [
                'name' => 'Legal',
                'description' => 'Solar regulatory compliance, Power Purchase Agreement contracts, land acquisition agreements, and legal counsel.',
            ],
            [
                'name' => 'Human Resource',
                'description' => 'Talent acquisition, employee relations, onboarding, performance management, and Human Resource policy.',
            ],
        ];

        foreach ($departments as $deptData) {
            Department::updateOrCreate(
                ['name' => $deptData['name']],
                [
                    'description' => $deptData['description'],
                ]
            );
        }
    }
}
