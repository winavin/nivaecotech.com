<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            // System Administration & Core User Roles
            [
                'name' => 'Super Administrator',
                'description' => 'Global Super Administrator role with full system authorization.',
                'department' => 'Management',
                'parent_role' => null,
            ],
            [
                'name' => 'Admin',
                'description' => 'Administrative lead with management access across departments.',
                'department' => 'Management',
                'parent_role' => null,
            ],
            [
                'name' => 'Employee',
                'description' => 'Default staff employee role with standard portal access.',
                'department' => 'Operations',
                'parent_role' => null,
            ],
            [
                'name' => 'Customer',
                'description' => 'Client portal role for project stakeholders and customers.',
                'department' => 'Sales',
                'parent_role' => null,
            ],
            [
                'name' => 'Vendor',
                'description' => 'Vendor and supplier partner role.',
                'department' => 'Operations',
                'parent_role' => null,
            ],

            // Top Executive
            [
                'name' => 'Chief Executive Officer',
                'description' => 'Top executive responsible for overall company performance and direction.',
                'department' => 'Management',
                'parent_role' => null,
            ],

            // C-Level & Board Level (Reporting to Chief Executive Officer)
            [
                'name' => 'Chief Financial Officer',
                'description' => 'Chief Financial Officer overseeing financial operations, accounts, and budgeting.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Chief Advisor',
                'description' => 'Strategic corporate advisor providing high-level guidance.',
                'department' => 'Management',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Director',
                'description' => 'Board level director overseeing company governance.',
                'department' => 'Management',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Operation Head',
                'description' => 'Head of operations responsible for solar project execution and site management.',
                'department' => 'Operations',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Human Resource Manager',
                'description' => 'Head of Human Resources and talent management.',
                'department' => 'Human Resource',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Sales Coordinator',
                'description' => 'Coordinates sales activities, proposals, and client communications.',
                'department' => 'Sales',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Design Engineer',
                'description' => 'Designs Photovoltaic solar arrays, single-line diagrams, and electrical layouts.',
                'department' => 'Research and Development',
                'parent_role' => 'Chief Executive Officer',
            ],
            [
                'name' => 'Consultant',
                'description' => 'External specialized business or financial consultant.',
                'department' => 'Management',
                'parent_role' => 'Chief Executive Officer',
            ],

            // Finance & Accounting (Reporting to Chief Financial Officer)
            [
                'name' => 'Accounts Manager',
                'description' => 'Oversees accounting operations, ledgers, and financial records.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Chief Financial Officer',
            ],
            [
                'name' => 'Junior Accounts Manager',
                'description' => 'Junior accounts manager assisting accounting lead.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Chief Financial Officer',
            ],
            [
                'name' => 'Finance Manager',
                'description' => 'Finance manager overseeing financial strategy and fiscal compliance.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Accounts Manager',
            ],
            [
                'name' => 'Accountant',
                'description' => 'Handles day-to-day accounting transactions, vouchers, and reconciliations.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Accounts Manager',
            ],
            [
                'name' => 'Junior Accountant',
                'description' => 'Assists with voucher entries and petty cash accounting.',
                'department' => 'Bookkeeping',
                'parent_role' => 'Junior Accounts Manager',
            ],
            [
                'name' => 'Management Trainee',
                'description' => 'Management trainee rotative program across business units.',
                'department' => 'Management',
                'parent_role' => 'Chief Financial Officer',
            ],

            // Operations & Site Leadership (Reporting to Operation Head)
            [
                'name' => 'Site Manager',
                'description' => 'Manages field execution, logistics, and site installation teams.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Site Administration Head',
                'description' => 'Head of site administrative and logistics operations.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Site Executive',
                'description' => 'Field executive overseeing site progress and operations.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Site Incharge',
                'description' => 'Incharge of daily site operations, safety, and milestone execution.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Operations & Maintenance Engineer',
                'description' => 'Operations and maintenance engineer managing solar plant performance.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Key Account Manager',
                'description' => 'Manages primary corporate client accounts and relationships.',
                'department' => 'Sales',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Business Development Executive',
                'description' => 'Identifies new commercial solar opportunities and client outreach.',
                'department' => 'Sales',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Marketing Trainee',
                'description' => 'Assists with marketing campaigns and market research.',
                'department' => 'Marketing',
                'parent_role' => 'Operation Head',
            ],

            // Mid & Field Site Roles
            [
                'name' => 'Site Administrator',
                'description' => 'Handles site documentation, attendance, and administrative support.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Junior Site Supervisor',
                'description' => 'Assists site incharge with daily field supervision.',
                'department' => 'Operations',
                'parent_role' => 'Operation Head',
            ],
            [
                'name' => 'Electrical Engineer',
                'description' => 'Electrical engineer managing grid connection, inverters, and transformers.',
                'department' => 'Operations',
                'parent_role' => 'Site Incharge',
            ],
            [
                'name' => 'Site Engineer',
                'description' => 'On-site engineering supervision and technical quality control.',
                'department' => 'Operations',
                'parent_role' => 'Site Executive',
            ],

            // Field Technicians
            [
                'name' => 'Technician',
                'description' => 'Solar PV installation, panel mounting, and cabling technician.',
                'department' => 'Operations',
                'parent_role' => 'Site Manager',
            ],
            [
                'name' => 'Site Technician',
                'description' => 'Field technician assisting site engineers with physical installation.',
                'department' => 'Operations',
                'parent_role' => 'Site Incharge',
            ],
        ];

        // Cache departments for fast lookup
        $departmentsByName = Department::all()->keyBy('name');

        // Pass 1: Create all roles with department_id
        foreach ($roles as $r) {
            $dept = $departmentsByName->get($r['department']);

            Role::firstOrCreate(
                ['name' => $r['name']],
                [
                    'guard_name' => 'web',
                    'description' => $r['description'],
                    'department_id' => $dept?->id,
                ]
            );
        }

        // Pass 2: Set parent_role_id hierarchy links
        foreach ($roles as $r) {
            if (! empty($r['parent_role'])) {
                $parent = Role::where('name', $r['parent_role'])->first();
                if ($parent) {
                    Role::where('name', $r['name'])->update([
                        'parent_role_id' => $parent->id,
                    ]);
                }
            }
        }
    }
}
