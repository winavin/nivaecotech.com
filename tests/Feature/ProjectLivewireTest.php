<?php

use App\Models\Department;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated user can render livewire projects page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/projects')
        ->assertStatus(200);
});

test('guest user is redirected to login when accessing projects page', function () {
    $this->get('/projects')
        ->assertRedirect('/login');
});

test('user can create capex solar project via livewire component', function () {
    $user = User::factory()->create();
    $dept = Department::create(['name' => 'Solar Engineering', 'slug' => 'solar-engineering']);

    Livewire::actingAs($user)
        ->test('pages::employee.projects.index')
        ->set('code', 'PRJ-CAP-2026-999')
        ->set('name', '5MW Ground Mounted Solar Park')
        ->set('slug', '5mw-ground-mounted-solar-park')
        ->set('type', 'capex')
        ->set('system_type', 'ground_mounted')
        ->set('client_name', 'Renewable Power Ltd')
        ->set('location', 'Jaipur, Rajasthan')
        ->set('capacity_kwp', 5000)
        ->set('budget', 200000000)
        ->set('contract_value', 230000000)
        ->set('status', 'in_progress')
        ->set('start_date', '2026-02-01')
        ->set('target_completion_date', '2026-10-31')
        ->set('department_id', $dept->id)
        ->set('project_manager_id', $user->id)
        ->call('createProject')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('projects', [
        'code' => 'PRJ-CAP-2026-999',
        'name' => '5MW Ground Mounted Solar Park',
        'type' => 'capex',
        'system_type' => 'ground_mounted',
        'client_name' => 'Renewable Power Ltd',
        'capacity_kwp' => 5000,
        'department_id' => $dept->id,
        'project_manager_id' => $user->id,
    ]);
});

test('user can create opex and maintenance projects', function () {
    $user = User::factory()->create();

    // Create OPEX
    Livewire::actingAs($user)
        ->test('pages::employee.projects.index')
        ->set('code', 'PRJ-OPX-2026-101')
        ->set('name', 'Rooftop RESCO 500kWp')
        ->set('slug', 'rooftop-resco-500kwp')
        ->set('type', 'opex')
        ->set('system_type', 'rooftop')
        ->set('client_name', 'Industrial Textiles Corp')
        ->set('location', 'Ahmedabad, Gujarat')
        ->set('capacity_kwp', 500)
        ->set('status', 'in_progress')
        ->call('createProject')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('projects', [
        'code' => 'PRJ-OPX-2026-101',
        'type' => 'opex',
    ]);

    // Create Maintenance
    Livewire::actingAs($user)
        ->test('pages::employee.projects.index')
        ->set('code', 'PRJ-MNT-2026-202')
        ->set('name', '10MW Solar Park O&M Contract')
        ->set('slug', '10mw-solar-park-om-contract')
        ->set('type', 'maintenance')
        ->set('system_type', 'solar_park')
        ->set('client_name', 'Sun Grid Power')
        ->set('location', 'Bhadla, Rajasthan')
        ->set('capacity_kwp', 10000)
        ->set('status', 'in_progress')
        ->call('createProject')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('projects', [
        'code' => 'PRJ-MNT-2026-202',
        'type' => 'maintenance',
    ]);
});

test('user can filter projects by project type', function () {
    $user = User::factory()->create();

    $capexProject = Project::factory()->create(['type' => 'capex', 'name' => 'Capex Solar Park']);
    $opexProject = Project::factory()->create(['type' => 'opex', 'name' => 'Opex Rooftop']);

    Livewire::actingAs($user)
        ->test('pages::employee.projects.index')
        ->set('typeFilter', 'capex')
        ->assertSee('Capex Solar Park')
        ->assertDontSee('Opex Rooftop');
});

test('user can delete solar project via livewire component', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['name' => 'Project To Delete']);

    Livewire::actingAs($user)
        ->test('pages::employee.projects.index')
        ->call('deleteProject', $project->id);

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});
