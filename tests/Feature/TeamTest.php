<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\Role;
use App\Models\Team;
use App\Models\TeamUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->superAdmin = User::factory()->create(['name' => 'Super Admin', 'email' => 'super@admin.com']);
    $role = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $this->superAdmin->assignRole($role);
});

test('user can belong to team without roles', function () {
    $team = Team::factory()->create(['name' => 'Engineering Team']);
    $user = User::factory()->create(['name' => 'Jane Engineer']);

    $teamUser = TeamUser::create([
        'team_id' => $team->id,
        'user_id' => $user->id,
    ]);

    expect($team->users)->toHaveCount(1)
        ->and($team->users->first()->name)->toBe('Jane Engineer')
        ->and($teamUser->parent_team_user_id)->toBeNull();
});

test('one team can contain multiple reporting trees', function () {
    $team = Team::factory()->create(['name' => 'Solar Operations Team']);
    $lead1 = User::factory()->create(['name' => 'Lead Engineer 1']);
    $lead2 = User::factory()->create(['name' => 'Lead Engineer 2']);
    $dev1 = User::factory()->create(['name' => 'Junior Engineer 1']);

    // Root 1
    $root1 = TeamUser::create([
        'team_id' => $team->id,
        'user_id' => $lead1->id,
    ]);

    // Child of Root 1
    TeamUser::create([
        'team_id' => $team->id,
        'user_id' => $dev1->id,
        'parent_team_user_id' => $root1->id,
    ]);

    // Root 2 (Second Tree in the same Team!)
    $root2 = TeamUser::create([
        'team_id' => $team->id,
        'user_id' => $lead2->id,
    ]);

    expect($team->rootNodes)->toHaveCount(2)
        ->and($root1->children)->toHaveCount(1)
        ->and($root2->children)->toHaveCount(0);
});

test('one team can be attached to multiple projects with start date and end date', function () {
    $team = Team::factory()->create(['name' => 'EPC Execution Team']);
    $project1 = Project::factory()->create(['name' => 'Solar Park Alpha']);
    $project2 = Project::factory()->create(['name' => 'Rooftop Beta']);

    $team->projects()->attach($project1->id, [
        'start_date' => '2026-01-01',
        'end_date' => '2026-06-30',
    ]);

    $team->projects()->attach($project2->id, [
        'start_date' => '2026-07-01',
        'end_date' => '2026-12-31',
    ]);

    $attachedProjects = $team->fresh()->projects;
    expect($attachedProjects)->toHaveCount(2)
        ->and($attachedProjects->where('id', $project1->id)->first()->pivot->start_date)->toBe('2026-01-01')
        ->and($attachedProjects->where('id', $project2->id)->first()->pivot->end_date)->toBe('2026-12-31');
});

test('team belongs to department', function () {
    $dept = Department::factory()->create(['name' => 'Operations Department']);
    $team = Team::factory()->create([
        'name' => 'Solar Maintenance Team',
        'department_id' => $dept->id,
    ]);

    expect($team->department->id)->toBe($dept->id)
        ->and($team->department->name)->toBe('Operations Department')
        ->and($dept->teams)->toHaveCount(1)
        ->and($dept->teams->first()->id)->toBe($team->id);
});

test('super admin can create team via separate create page', function () {
    $dept = Department::factory()->create(['name' => 'R&D Department']);

    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.create')
        ->set('name', 'New Innovation Team')
        ->set('department_id', $dept->id)
        ->set('description', 'Build R&D assets')
        ->call('saveTeam')
        ->assertHasNoErrors()
        ->assertRedirect();

    $this->assertDatabaseHas('teams', [
        'name' => 'New Innovation Team',
        'department_id' => $dept->id,
    ]);
});

test('super admin can edit team and add tree wise members', function () {
    $team = Team::factory()->create(['name' => 'Original Team Name']);
    $user1 = User::factory()->create(['name' => 'Team Lead']);
    $user2 = User::factory()->create(['name' => 'Team Member']);

    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('name', 'Updated Team Name')
        ->call('saveTeam')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('teams', [
        'id' => $team->id,
        'name' => 'Updated Team Name',
    ]);

    // Add root member
    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('memberUserId', $user1->id)
        ->call('saveTeamMember')
        ->assertHasNoErrors();

    $rootNode = TeamUser::where('team_id', $team->id)->where('user_id', $user1->id)->first();
    expect($rootNode)->not->toBeNull();

    // Add child reporting member under rootNode
    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('memberUserId', $user2->id)
        ->set('parentTeamUserId', $rootNode->id)
        ->call('saveTeamMember')
        ->assertHasNoErrors();

    $childNode = TeamUser::where('team_id', $team->id)->where('user_id', $user2->id)->first();
    expect($childNode)->not->toBeNull()
        ->and($childNode->parent_team_user_id)->toBe($rootNode->id);
});

test('user cannot be repeated in a single team', function () {
    $team = Team::factory()->create(['name' => 'Strict Unique Team']);
    $user = User::factory()->create(['name' => 'Unique User']);

    TeamUser::create([
        'team_id' => $team->id,
        'user_id' => $user->id,
    ]);

    // Attempting to add same user to the same team via livewire should fail validation
    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('memberUserId', $user->id)
        ->call('saveTeamMember')
        ->assertHasErrors(['memberUserId']);
});

test('super admin can attach multiple projects to team with start and end dates', function () {
    $team = Team::factory()->create(['name' => 'Solar Projects Team']);
    $project1 = Project::factory()->create(['name' => 'Project Alpha']);
    $project2 = Project::factory()->create(['name' => 'Project Beta']);

    // Attach Project 1
    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('selectedProjectId', $project1->id)
        ->set('projectStartDate', '2026-01-01')
        ->set('projectEndDate', '2026-06-30')
        ->call('attachProject')
        ->assertHasNoErrors();

    // Attach Project 2
    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.edit', ['team' => $team])
        ->set('selectedProjectId', $project2->id)
        ->set('projectStartDate', '2026-07-01')
        ->set('projectEndDate', '2026-12-31')
        ->call('attachProject')
        ->assertHasNoErrors();

    $team->refresh();
    expect($team->projects)->toHaveCount(2)
        ->and($team->projects->where('id', $project1->id)->first()->pivot->start_date)->toBe('2026-01-01')
        ->and($team->projects->where('id', $project2->id)->first()->pivot->end_date)->toBe('2026-12-31');
});

test('super admin can view team via show page', function () {
    $team = Team::factory()->create(['name' => 'Showcase Team']);

    Livewire::actingAs($this->superAdmin)
        ->test('pages::super-admin.teams.show', ['team' => $team])
        ->assertSee('Showcase Team');
});

test('user current team is saved to database and restored on new session', function () {
    $team1 = Team::factory()->create(['name' => 'Team One']);
    $team2 = Team::factory()->create(['name' => 'Team Two']);
    $user = User::factory()->create(['name' => 'John Developer']);

    $user->teams()->attach([$team1->id, $team2->id]);

    // Switch team to team2
    $user->switchTeam($team2);

    expect($user->fresh()->current_team_id)->toBe($team2->id);

    // Clear session to simulate new login/session
    session()->flush();

    // Fetch user again and verify currentTeam returns team2 from database
    $reloadedUser = User::find($user->id);
    expect($reloadedUser->currentTeam->id)->toBe($team2->id)
        ->and(session('current_team_id'))->toBe($team2->id);
});
