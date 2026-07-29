<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managementDept = Department::where('name', 'Management')->first();
        $operationsDept = Department::where('name', 'Operations')->first();
        $financeDept = Department::where('name', 'Bookkeeping')->first();
        $salesDept = Department::where('name', 'Sales')->first();
        $hrDept = Department::where('name', 'Human Resource')->first();

        // Helper function to create position seat and assign to user
        $createPositionNode = function (
            string $userName,
            string $email,
            string $roleName,
            string $positionTitle,
            ?Position $parentPosition = null,
            ?Department $dept = null
        ): Position {
            $role = Role::where('name', $roleName)->first();

            $position = Position::updateOrCreate(
                [
                    'name' => $positionTitle,
                ],
                [
                    'department_id' => $dept?->id,
                    'role_id' => $role?->id,
                    'parent_position_id' => $parentPosition?->id,
                ]
            );

            $user = User::where('email', $email)->first();
            if ($user && $position) {
                $user->assignPosition($position);
                if ($role) {
                    $user->assignRole($role);
                }
            }

            return $position;
        };

        // ==========================================
        // 1. ROOT LEVEL: CEO
        // ==========================================
        $ceoPos = $createPositionNode(
            'Ajay Ramesh Mundada',
            'ajay.mundada@nivaecotech.com',
            'Chief Executive Officer',
            'Chief Executive Officer Seat',
            null,
            $managementDept
        );

        // ==========================================
        // 2. DIRECT REPORTS TO CEO
        // ==========================================
        $hrManagerPos = $createPositionNode(
            'Sagar Sanjeev Dabhade',
            'sagar.dabhade@nivaecotech.com',
            'Human Resource Manager',
            'Human Resource Manager Seat',
            $ceoPos,
            $hrDept
        );

        $deepakOpsHeadPos = $createPositionNode(
            'Deepak Gokuldas Mundada',
            'deepak.mundada@nivaecotech.com',
            'Operation Head',
            'Operation Head Seat (Deepak)',
            $ceoPos,
            $operationsDept
        );

        $cfoPos = $createPositionNode(
            'Sushil Patil',
            'sushil.patil@nivaecotech.com',
            'Chief Financial Officer',
            'Chief Financial Officer Seat',
            $ceoPos,
            $financeDept
        );

        $consultantPos = $createPositionNode(
            'Aniruddha Pandit',
            'aniruddha.pandit@nivaecotech.com',
            'Consultant',
            'Consultant Seat',
            $ceoPos,
            $managementDept
        );

        $salesCoordPos = $createPositionNode(
            'Jyotiprasad T Shinde',
            'jyotiprasad.shinde@nivaecotech.com',
            'Sales Coordinator',
            'Sales Coordinator Seat',
            $ceoPos,
            $salesDept
        );

        $designEngPos = $createPositionNode(
            'Raj Raju Pandit',
            'raj.pandit@nivaecotech.com',
            'Design Engineer',
            'Design Engineer Seat',
            $ceoPos,
            $operationsDept
        );

        $ayushOpsHeadPos = $createPositionNode(
            'Ayush Agrawal',
            'ayush.agrawal@nivaecotech.com',
            'Operation Head',
            'Operation Head Seat (Ayush)',
            $ceoPos,
            $operationsDept
        );

        $chiefAdvisorPos = $createPositionNode(
            'Pravesh Rajesh Bhatia',
            'pravesh.bhatia@nivaecotech.com',
            'Chief Advisor',
            'Chief Advisor Seat',
            $ceoPos,
            $managementDept
        );

        $directorPos = $createPositionNode(
            'Acharan Bhanu',
            'acharan.bhanu@nivaecotech.com',
            'Director',
            'Director Seat',
            $ceoPos,
            $managementDept
        );

        // ==========================================
        // 3. SUBTREE UNDER DEEPAK GOKULDAS MUNDADA
        // ==========================================
        $createPositionNode(
            'Devsing Rajsing',
            'devsing.rajsing@nivaecotech.com',
            'Marketing Trainee',
            'Marketing Trainee Seat',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Santosh Deoraoji',
            'santosh.deoraoji@nivaecotech.com',
            'Business Development Executive',
            'Business Development Executive Seat (Santosh)',
            $deepakOpsHeadPos,
            $salesDept
        );

        $omEngineerPos = $createPositionNode(
            'Vivek Dattatraya',
            'vivek.dattatraya@nivaecotech.com',
            'Operations & Maintenance Engineer',
            'Operations & Maintenance Engineer Seat (Vivek)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Dinesh Dattatray',
            'dinesh.dattatray@nivaecotech.com',
            'Technician',
            'Technician Seat (Dinesh)',
            $omEngineerPos,
            $operationsDept
        );

        $createPositionNode(
            'Prashant Limbaji',
            'prashant.limbaji@nivaecotech.com',
            'Technician',
            'Technician Seat (Prashant)',
            $omEngineerPos,
            $operationsDept
        );

        $createPositionNode(
            'Abdul Samad Yondage',
            'abdul.samad@nivaecotech.com',
            'Site Incharge',
            'Site Incharge Seat (Abdul Samad)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $rahulSiteInchargePos = $createPositionNode(
            'Rahul Dattatray',
            'rahul.dattatray@nivaecotech.com',
            'Site Incharge',
            'Site Incharge Seat (Rahul)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Vikram Vijaykumar',
            'vikram.vijaykumar@nivaecotech.com',
            'Electrical Engineer',
            'Electrical Engineer Seat (Vikram)',
            $rahulSiteInchargePos,
            $operationsDept
        );

        $createPositionNode(
            'Ganesh Rajendra',
            'ganesh.rajendra@nivaecotech.com',
            'Electrical Engineer',
            'Electrical Engineer Seat (Ganesh)',
            $rahulSiteInchargePos,
            $operationsDept
        );

        $ankushSiteInchargePos = $createPositionNode(
            'Ankush Narayan',
            'ankush.narayan@nivaecotech.com',
            'Site Incharge',
            'Site Incharge Seat (Ankush)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Om Vijay Kokare',
            'om.kokare@nivaecotech.com',
            'Technician',
            'Technician Seat (Om Kokare)',
            $ankushSiteInchargePos,
            $operationsDept
        );

        $createPositionNode(
            'Sudhir Shinde',
            'sudhir.shinde@nivaecotech.com',
            'Technician',
            'Technician Seat (Sudhir Shinde)',
            $ankushSiteInchargePos,
            $operationsDept
        );

        $createPositionNode(
            'Sambhaji Shivaji',
            'sambhaji.shivaji@nivaecotech.com',
            'Junior Site Supervisor',
            'Junior Site Supervisor Seat',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $maheshSiteAdminPos = $createPositionNode(
            'Mahesh Pralhad',
            'mahesh.pralhad@nivaecotech.com',
            'Site Administrator',
            'Site Administrator Seat (Mahesh)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Tushar Sanjay Howal',
            'tushar.howal@nivaecotech.com',
            'Junior Site Supervisor',
            'Junior Site Supervisor Seat (Tushar)',
            $maheshSiteAdminPos,
            $operationsDept
        );

        $createPositionNode(
            'Somnath Pandit',
            'somnath.pandit@nivaecotech.com',
            'Site Administration Head',
            'Site Administration Head Seat',
            $deepakOpsHeadPos,
            $operationsDept
        );

        $aniketSiteManagerPos = $createPositionNode(
            'Aniket Vaman Shinde',
            'aniket.shinde@nivaecotech.com',
            'Site Manager',
            'Site Manager Seat (Aniket)',
            $deepakOpsHeadPos,
            $operationsDept
        );

        // Technicians reporting to Aniket Vaman Shinde
        $aniketTechnicians = [
            ['name' => 'Sandipakumar', 'email' => 'sandipakumar@nivaecotech.com'],
            ['name' => 'Gaibee Balu Sutar', 'email' => 'gaibee.sutar@nivaecotech.com'],
            ['name' => 'Sudhir Balaso Dhage', 'email' => 'sudhir.dhage@nivaecotech.com'],
            ['name' => 'Ajit Shrimant Khandekar', 'email' => 'ajit.khandekar@nivaecotech.com'],
            ['name' => 'Amar Balbhim Metkari', 'email' => 'amar.metkari@nivaecotech.com'],
            ['name' => 'Akshay Ghule', 'email' => 'akshay.ghule@nivaecotech.com'],
            ['name' => 'Akshay Kamble', 'email' => 'akshay.kamble@nivaecotech.com'],
            ['name' => 'Tushar Mali', 'email' => 'tushar.mali@nivaecotech.com'],
            ['name' => 'Ankush Namdev Dodake', 'email' => 'ankush.dodake@nivaecotech.com'],
            ['name' => 'Abhishek Mane', 'email' => 'abhishek.mane@nivaecotech.com'],
            ['name' => 'Shrikant Jayant Gove', 'email' => 'shrikant.gove@nivaecotech.com'],
            ['name' => 'Vijay Vikas Lokhande', 'email' => 'vijay.lokhande@nivaecotech.com'],
            ['name' => 'Kundlik Uttam Solanakar', 'email' => 'kundlik.solanakar@nivaecotech.com'],
            ['name' => 'Mahesh Mohan Hembade', 'email' => 'mahesh.hembade@nivaecotech.com'],
            ['name' => 'Digambar Mayappa Yedave', 'email' => 'digambar.yedave@nivaecotech.com'],
        ];

        foreach ($aniketTechnicians as $tech) {
            $createPositionNode(
                $tech['name'],
                $tech['email'],
                'Technician',
                "Technician Seat ({$tech['name']})",
                $aniketSiteManagerPos,
                $operationsDept
            );
        }

        // ==========================================
        // 4. SUBTREE UNDER SUSHIL PATIL (CFO)
        // ==========================================
        $poojaAccountsManagerPos = $createPositionNode(
            'Pooja Kundan Virkar',
            'pooja.virkar@nivaecotech.com',
            'Accounts Manager',
            'Accounts Manager Seat',
            $cfoPos,
            $financeDept
        );

        $createPositionNode(
            'Pradnya Shirke',
            'pradnya.shirke@nivaecotech.com',
            'Accountant',
            'Accountant Seat (Pradnya)',
            $poojaAccountsManagerPos,
            $financeDept
        );

        $createPositionNode(
            'Amol Shantaram',
            'amol.shantaram@nivaecotech.com',
            'Finance Manager',
            'Finance Manager Seat',
            $poojaAccountsManagerPos,
            $financeDept
        );

        $shantanuJrAccountsManagerPos = $createPositionNode(
            'Shantanu Bamane',
            'shantanu.bamane@nivaecotech.com',
            'Junior Accounts Manager',
            'Junior Accounts Manager Seat',
            $cfoPos,
            $financeDept
        );

        $createPositionNode(
            'Rahul Balu Jadhav',
            'rahul.jadhav@nivaecotech.com',
            'Junior Accountant',
            'Junior Accountant Seat',
            $shantanuJrAccountsManagerPos,
            $financeDept
        );

        $createPositionNode(
            'Vijay Balasaheb',
            'vijay.balasaheb@nivaecotech.com',
            'Accountant',
            'Accountant Seat (Vijay)',
            $shantanuJrAccountsManagerPos,
            $financeDept
        );

        $createPositionNode(
            'Deeksha Dileep',
            'deeksha.dileep@nivaecotech.com',
            'Management Trainee',
            'Management Trainee Seat',
            $cfoPos,
            $financeDept
        );

        // ==========================================
        // 5. SUBTREE UNDER AYUSH AGRAWAL (OPERATION HEAD)
        // ==========================================
        $praphullaSiteExecPos = $createPositionNode(
            'Praphulla Purandare',
            'praphulla.purandare@nivaecotech.com',
            'Site Executive',
            'Site Executive Seat (Praphulla)',
            $ayushOpsHeadPos,
            $operationsDept
        );

        $createPositionNode(
            'Sahil Ashok Kamble',
            'sahil.kamble@nivaecotech.com',
            'Site Engineer',
            'Site Engineer Seat',
            $praphullaSiteExecPos,
            $operationsDept
        );

        $dharmendraSiteInchargePos = $createPositionNode(
            'Dharmendra Bahadur',
            'dharmendra.bahadur@nivaecotech.com',
            'Site Incharge',
            'Site Incharge Seat (Dharmendra)',
            $praphullaSiteExecPos,
            $operationsDept
        );

        $createPositionNode(
            'Laljee Singh Yadav',
            'laljee.yadav@nivaecotech.com',
            'Site Technician',
            'Site Technician Seat',
            $dharmendraSiteInchargePos,
            $operationsDept
        );

        $createPositionNode(
            'Akshay Anant Patil',
            'akshay.patil@nivaecotech.com',
            'Key Account Manager',
            'Key Account Manager Seat',
            $ayushOpsHeadPos,
            $salesDept
        );

        $createPositionNode(
            'Umesh Uddhavrao',
            'umesh.uddhavrao@nivaecotech.com',
            'Business Development Executive',
            'Business Development Executive Seat (Umesh)',
            $ayushOpsHeadPos,
            $salesDept
        );
    }
}
