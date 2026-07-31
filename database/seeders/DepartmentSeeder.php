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
        $hierarchy = [
            [
                'name' => 'Management',
                'description' => 'Executive leadership, overall organization strategy, and high-level decision making.',
                'sub_departments' => [],
            ],
            [
                'name' => 'Accounts',
                'description' => 'Financial accounting, compliance, reporting, and fiscal management.',
                'sub_departments' => [
                    [
                        'name' => 'Bookkeeping',
                        'description' => 'Financial accounting, invoicing, project budgeting, payroll, and audit compliance.',
                    ],
                    [
                        'name' => 'Legal',
                        'description' => 'Solar regulatory compliance, Power Purchase Agreement contracts, land acquisition agreements, and legal counsel.',
                    ],
                    [
                        'name' => 'Reporting',
                        'description' => 'Financial statement generation, performance analytics, and investor reporting.',
                    ],
                ],
            ],
            [
                'name' => 'Operations',
                'description' => 'Solar park Engineering, Procurement, and Construction execution, site logistics, installation, and Operations & Maintenance operations.',
                'sub_departments' => [
                    [
                        'name' => 'Site Logistics',
                        'description' => 'Supply chain planning, material movement, inventory management, and site delivery.',
                    ],
                    [
                        'name' => 'EPC Execution',
                        'description' => 'Engineering, Procurement, and Construction solar project execution and site setup.',
                    ],
                    [
                        'name' => 'Operations & Maintenance',
                        'description' => 'Solar park monitoring, preventive maintenance, repair work, and asset performance.',
                    ],
                ],
            ],
            [
                'name' => 'Marketing',
                'description' => 'Brand management, lead generation, market research, and solar marketing campaigns.',
                'sub_departments' => [],
            ],
            [
                'name' => 'Sales',
                'description' => 'Client acquisition, commercial & industrial solar Power Purchase Agreement sales, and EPC contracts.',
                'sub_departments' => [],
            ],
            [
                'name' => 'Research and Development',
                'description' => 'Solar Photovoltaic tech research, efficiency optimization, battery storage integration, and microgrids.',
                'sub_departments' => [],
            ],
            [
                'name' => 'Human Resource',
                'description' => 'Talent acquisition, employee relations, onboarding, performance management, and Human Resource policy.',
                'sub_departments' => [],
            ],
        ];

        foreach ($hierarchy as $parentData) {
            $parent = Department::updateOrCreate(
                ['name' => $parentData['name']],
                [
                    'description' => $parentData['description'],
                    'parent_department_id' => null,
                ]
            );

            foreach ($parentData['sub_departments'] as $subData) {
                Department::updateOrCreate(
                    ['name' => $subData['name']],
                    [
                        'description' => $subData['description'],
                        'parent_department_id' => $parent->id,
                    ]
                );
            }
        }
    }
}
