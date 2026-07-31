<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Pipeline;
use App\Models\Product;
use App\Models\Team;
use App\Models\TeamUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Clear existing teams and team node assignments
        Schema::disableForeignKeyConstraints();
        TeamUser::query()->delete();
        Team::query()->delete();
        Schema::enableForeignKeyConstraints();

        // 2. Fetch Sales Department
        $salesDept = Department::where('slug', 'sales')->first()
            ?? Department::firstOrCreate(['name' => 'Sales', 'slug' => 'sales'], ['description' => 'Sales & Commercial Operations']);

        // 3. Helper to find user by name keyword
        $findUser = function (string ...$keywords): ?User {
            foreach ($keywords as $kw) {
                $user = User::where('name', 'like', "%{$kw}%")->first();
                if ($user) {
                    return $user;
                }
            }

            return null;
        };

        $ajay = $findUser('Ajay');
        $pravesh = $findUser('Pravesh');
        $santosh = $findUser('Santosh');
        $jayesh = $findUser('Jayesh');
        $dev = $findUser('Devsing', 'Dev');
        $shriram = $findUser('Shriram');
        $diksha = $findUser('Deeksha', 'Diksha');

        // 4. Create Rooftop Solar Sales Team
        // Hierarchy: Ajay -> Pravesh -> Santosh -> Jayesh -> Dev
        $rooftopTeam = Team::create([
            'department_id' => $salesDept->id,
            'name' => 'Rooftop Solar Sales Team',
            'description' => 'Dedicated sales & commercial team for rooftop solar projects.',
        ]);

        if ($ajay) {
            $ajayNode = TeamUser::create([
                'team_id' => $rooftopTeam->id,
                'user_id' => $ajay->id,
                'parent_team_user_id' => null,
                'order' => 1,
            ]);

            if ($pravesh) {
                $praveshNode = TeamUser::create([
                    'team_id' => $rooftopTeam->id,
                    'user_id' => $pravesh->id,
                    'parent_team_user_id' => $ajayNode->id,
                    'order' => 1,
                ]);

                if ($santosh) {
                    $santoshNode = TeamUser::create([
                        'team_id' => $rooftopTeam->id,
                        'user_id' => $santosh->id,
                        'parent_team_user_id' => $praveshNode->id,
                        'order' => 1,
                    ]);

                    if ($jayesh) {
                        $jayeshNode = TeamUser::create([
                            'team_id' => $rooftopTeam->id,
                            'user_id' => $jayesh->id,
                            'parent_team_user_id' => $santoshNode->id,
                            'order' => 1,
                        ]);

                        if ($dev) {
                            TeamUser::create([
                                'team_id' => $rooftopTeam->id,
                                'user_id' => $dev->id,
                                'parent_team_user_id' => $jayeshNode->id,
                                'order' => 1,
                            ]);
                        }
                    }
                }
            }
        }

        // 5. Create Open Access Sales Team
        // Hierarchy: Ajay -> Pravesh -> Shriram -> Dev + Diksha
        $openAccessTeam = Team::create([
            'department_id' => $salesDept->id,
            'name' => 'Open Access Sales Team',
            'description' => 'Sales team for utility scale and open access solar parks.',
        ]);

        if ($ajay) {
            $ajayNodeOA = TeamUser::create([
                'team_id' => $openAccessTeam->id,
                'user_id' => $ajay->id,
                'parent_team_user_id' => null,
                'order' => 1,
            ]);

            if ($pravesh) {
                $praveshNodeOA = TeamUser::create([
                    'team_id' => $openAccessTeam->id,
                    'user_id' => $pravesh->id,
                    'parent_team_user_id' => $ajayNodeOA->id,
                    'order' => 1,
                ]);

                if ($shriram) {
                    $shriramNodeOA = TeamUser::create([
                        'team_id' => $openAccessTeam->id,
                        'user_id' => $shriram->id,
                        'parent_team_user_id' => $praveshNodeOA->id,
                        'order' => 1,
                    ]);

                    if ($dev) {
                        TeamUser::create([
                            'team_id' => $openAccessTeam->id,
                            'user_id' => $dev->id,
                            'parent_team_user_id' => $shriramNodeOA->id,
                            'order' => 1,
                        ]);
                    }

                    if ($diksha) {
                        TeamUser::create([
                            'team_id' => $openAccessTeam->id,
                            'user_id' => $diksha->id,
                            'parent_team_user_id' => $shriramNodeOA->id,
                            'order' => 2,
                        ]);
                    }
                }
            }
        }

        // Fetch Operations Department
        $opsDept = Department::where('slug', 'operations')->first()
            ?? Department::firstOrCreate(['name' => 'Operations', 'slug' => 'operations'], ['description' => 'Solar park Engineering, Procurement, and Construction execution, site logistics, installation, and Operations & Maintenance operations.']);

        $deepak = $findUser('Deepak');
        $mahesh = $findUser('Mahesh');
        $aniket = $findUser('Aniket');
        $vijay = $findUser('Vijay');
        $rahul = $findUser('Rahul');
        $prashant = $findUser('Prashant');
        $ankush = $findUser('Ankush');
        $ganesh = $findUser('Ganesh');

        // 6. Create Solar EPC & Execution Team
        $epcTeam = Team::create([
            'department_id' => $opsDept->id,
            'name' => 'Solar EPC & Execution Team',
            'description' => 'Engineering, procurement, site management, and project execution team.',
        ]);

        if ($deepak) {
            $deepakNode = TeamUser::create([
                'team_id' => $epcTeam->id,
                'user_id' => $deepak->id,
                'parent_team_user_id' => null,
                'order' => 1,
            ]);

            if ($mahesh) {
                $maheshNode = TeamUser::create([
                    'team_id' => $epcTeam->id,
                    'user_id' => $mahesh->id,
                    'parent_team_user_id' => $deepakNode->id,
                    'order' => 1,
                ]);

                if ($aniket) {
                    $aniketNode = TeamUser::create([
                        'team_id' => $epcTeam->id,
                        'user_id' => $aniket->id,
                        'parent_team_user_id' => $maheshNode->id,
                        'order' => 1,
                    ]);

                    if ($vijay) {
                        TeamUser::create([
                            'team_id' => $epcTeam->id,
                            'user_id' => $vijay->id,
                            'parent_team_user_id' => $aniketNode->id,
                            'order' => 1,
                        ]);
                    }

                    if ($rahul) {
                        TeamUser::create([
                            'team_id' => $epcTeam->id,
                            'user_id' => $rahul->id,
                            'parent_team_user_id' => $aniketNode->id,
                            'order' => 2,
                        ]);
                    }
                }
            }
        }

        // 7. Create Solar Operations & Maintenance Team
        $omTeam = Team::create([
            'department_id' => $opsDept->id,
            'name' => 'Solar Operations & Maintenance Team',
            'description' => 'Operations & maintenance team managing active solar plants and SCADA.',
        ]);

        if ($deepak) {
            $deepakNodeOM = TeamUser::create([
                'team_id' => $omTeam->id,
                'user_id' => $deepak->id,
                'parent_team_user_id' => null,
                'order' => 1,
            ]);

            if ($prashant) {
                $prashantNodeOM = TeamUser::create([
                    'team_id' => $omTeam->id,
                    'user_id' => $prashant->id,
                    'parent_team_user_id' => $deepakNodeOM->id,
                    'order' => 1,
                ]);

                if ($ganesh) {
                    TeamUser::create([
                        'team_id' => $omTeam->id,
                        'user_id' => $ganesh->id,
                        'parent_team_user_id' => $prashantNodeOM->id,
                        'order' => 1,
                    ]);
                }

                if ($ankush) {
                    TeamUser::create([
                        'team_id' => $omTeam->id,
                        'user_id' => $ankush->id,
                        'parent_team_user_id' => $prashantNodeOM->id,
                        'order' => 2,
                    ]);
                }
            }
        }

        // 8. Associate sales teams with Sales Pipeline
        $salesPipeline = Pipeline::where('type', 'sales')->first()
            ?? Pipeline::where('is_default', true)->first()
            ?? Pipeline::first();

        if ($salesPipeline) {
            $salesPipeline->teams()->sync([$rooftopTeam->id, $openAccessTeam->id]);
        }

        // 9. Associate Rooftop products with Rooftop team, Open Access products with Open Access team
        $rooftopProducts = Product::where('name', 'like', 'Rooftop%')->pluck('id');
        $openAccessProducts = Product::where('name', 'like', 'Open Access%')->pluck('id');

        $rooftopTeam->products()->sync($rooftopProducts);
        $openAccessTeam->products()->sync($openAccessProducts);
    }
}
