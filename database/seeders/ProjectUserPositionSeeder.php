<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\Project;
use App\Models\ProjectUserPosition;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectUserPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mangalvedha = Project::where('code', 'PRJ-CAP-2026-005')->first();
        $sangolaI = Project::where('code', 'PRJ-CAP-2026-006')->first();
        $kargani = Project::where('code', 'PRJ-CAP-2026-008')->first();

        // Fetch users
        $deepak = User::where('email', 'deepak.mundada@nivaecotech.com')->first();
        $mahesh = User::where('email', 'mahesh.patil@nivaecotech.com')->first();
        $aniket = User::where('email', 'aniket.shinde@nivaecotech.com')->first();
        $vijay = User::where('email', 'vijay.lokhande@nivaecotech.com')->first();
        $rahul = User::where('email', 'rahul.khadatare@nivaecotech.com')->first();
        $ankush = User::where('email', 'ankush.dethe@nivaecotech.com')->first();

        // Fetch position templates
        $siteManagerPos = Position::whereHas('role', fn ($r) => $r->where('slug', 'site-manager'))->first() ?? Position::first();
        $siteAdminPos = Position::whereHas('role', fn ($r) => $r->where('slug', 'site-admin'))->first() ?? Position::first();
        $elecEngPos = Position::whereHas('role', fn ($r) => $r->where('slug', 'site-electrical-engineer'))->first() ?? Position::first();
        $opsHeadPos = Position::whereHas('role', fn ($r) => $r->where('slug', 'operation-head'))->first() ?? Position::first();
        $siteInchargePos = Position::whereHas('role', fn ($r) => $r->where('slug', 'site-incharge'))->first() ?? Position::first();

        // 1. Mangalvedha Project Tree
        if ($mangalvedha && $deepak && $mahesh && $aniket && $vijay) {
            $root1 = ProjectUserPosition::updateOrCreate(
                ['project_id' => $mangalvedha->id, 'user_id' => $deepak->id],
                ['parent_project_user_position_id' => null, 'position_id' => $opsHeadPos?->id]
            );

            $adminNode = ProjectUserPosition::updateOrCreate(
                ['project_id' => $mangalvedha->id, 'user_id' => $mahesh->id],
                ['parent_project_user_position_id' => $root1->id, 'position_id' => $siteAdminPos?->id]
            );

            $managerNode = ProjectUserPosition::updateOrCreate(
                ['project_id' => $mangalvedha->id, 'user_id' => $aniket->id],
                ['parent_project_user_position_id' => $adminNode->id, 'position_id' => $siteManagerPos?->id]
            );

            ProjectUserPosition::updateOrCreate(
                ['project_id' => $mangalvedha->id, 'user_id' => $vijay->id],
                ['parent_project_user_position_id' => $managerNode->id, 'position_id' => $elecEngPos?->id]
            );
        }

        // 2. Sangola I Project Tree
        if ($sangolaI && $deepak && $rahul && $aniket) {
            $root2 = ProjectUserPosition::updateOrCreate(
                ['project_id' => $sangolaI->id, 'user_id' => $deepak->id],
                ['parent_project_user_position_id' => null, 'position_id' => $opsHeadPos?->id]
            );

            $inchargeNode = ProjectUserPosition::updateOrCreate(
                ['project_id' => $sangolaI->id, 'user_id' => $rahul->id],
                ['parent_project_user_position_id' => $root2->id, 'position_id' => $siteInchargePos?->id]
            );

            ProjectUserPosition::updateOrCreate(
                ['project_id' => $sangolaI->id, 'user_id' => $aniket->id],
                ['parent_project_user_position_id' => $inchargeNode->id, 'position_id' => $siteManagerPos?->id]
            );
        }

        // 3. Kargani Project Tree
        if ($kargani && $mahesh && $ankush) {
            $root3 = ProjectUserPosition::updateOrCreate(
                ['project_id' => $kargani->id, 'user_id' => $mahesh->id],
                ['parent_project_user_position_id' => null, 'position_id' => $siteAdminPos?->id]
            );

            ProjectUserPosition::updateOrCreate(
                ['project_id' => $kargani->id, 'user_id' => $ankush->id],
                ['parent_project_user_position_id' => $root3->id, 'position_id' => $siteInchargePos?->id]
            );
        }
    }
}
