<?php

use App\Models\Project;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated user can render project show page', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create([
        'code' => 'PRJ-CAP-2026-999',
        'name' => 'Mangalvedha Solar Park',
    ]);

    $this->actingAs($user)
        ->get(route('projects.show', $project->id))
        ->assertStatus(200)
        ->assertSee('Mangalvedha Solar Park')
        ->assertSee('PRJ-CAP-2026-999');
});

test('user can attach team to project with start date and end date on project show page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create(['email' => 'superadmin@example.com']);
    $superAdmin->assignRole($superAdminRole);

    $project = Project::factory()->create(['name' => 'Kargani Solar Project']);
    $team = Team::factory()->create(['name' => 'Field Execution Team']);

    Livewire::actingAs($superAdmin)
        ->test('pages::employee.projects.show', ['project' => $project])
        ->set('selectedTeamId', $team->id)
        ->set('teamStartDate', '2026-03-01')
        ->set('teamEndDate', '2026-09-30')
        ->call('attachTeam')
        ->assertHasNoErrors();

    expect($project->fresh()->teams)->toHaveCount(1)
        ->and($project->fresh()->teams->first()->pivot->start_date)->toBe('2026-03-01')
        ->and($project->fresh()->teams->first()->pivot->end_date)->toBe('2026-09-30');
});
