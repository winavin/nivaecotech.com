<?php

use App\Models\Department;
use App\Models\Pipeline;
use App\Models\PipelineStage;
use App\Models\Product;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated user can view client businesses page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('client-businesses.index'))
        ->assertOk();
});

test('authenticated user can create a client business', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::employee.client-businesses.index')
        ->set('name', 'SunTech Renewable Systems')
        ->set('email', 'contact@suntech.com')
        ->set('phone', '+91 99887 76655')
        ->call('saveBusiness')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('client_businesses', [
        'name' => 'SunTech Renewable Systems',
        'email' => 'contact@suntech.com',
    ]);
});

test('authenticated user can view leads index and kanban pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('leads.index'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('leads.kanban'))
        ->assertOk();
});

test('super admin can access pipelines and products pages', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $this->actingAs($superAdmin)
        ->get(route('pipelines.index'))
        ->assertOk();

    $this->actingAs($superAdmin)
        ->get(route('products.index'))
        ->assertOk();
});

test('product generates slug automatically on creation', function () {
    $product = Product::create([
        'name' => 'Monocrystalline Solar Panel 550Wp',
        'price' => 14500.00,
        'unit' => 'Module',
    ]);

    expect($product->slug)->toBe('monocrystalline-solar-panel-550wp');
});

test('regular user cannot access pipelines page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('pipelines.index'))
        ->assertForbidden();
});

test('super admin can access and create pipeline on dedicated create page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);
    $dept = Department::create(['name' => 'Solar Procurement', 'slug' => 'solar-procurement']);

    $this->actingAs($superAdmin)
        ->get(route('pipelines.create'))
        ->assertOk();

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.pipelines.create')
        ->set('name', 'Procurement Heavy Equipment')
        ->set('type', 'procurement')
        ->set('department_id', $dept->id)
        ->call('savePipeline')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('pipelines', [
        'name' => 'Procurement Heavy Equipment',
        'slug' => 'procurement-heavy-equipment',
        'department_id' => $dept->id,
        'type' => 'procurement',
    ]);
});

test('super admin can access and update pipeline on dedicated edit page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);
    $dept = Department::create(['name' => 'Operations', 'slug' => 'operations']);

    $pipeline = Pipeline::create([
        'name' => 'Initial Pipeline',
        'slug' => 'initial-pipeline',
        'type' => 'sales',
        'department_id' => $dept->id,
    ]);

    $this->actingAs($superAdmin)
        ->get(route('pipelines.edit', $pipeline->id))
        ->assertOk();

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.pipelines.edit', ['pipeline' => $pipeline])
        ->set('name', 'Updated Pipeline Name')
        ->call('savePipeline')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('pipelines', [
        'id' => $pipeline->id,
        'name' => 'Updated Pipeline Name',
        'slug' => 'updated-pipeline-name',
    ]);
});

test('super admin can swap stage order via livewire component', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);
    $dept = Department::create(['name' => 'Sales', 'slug' => 'sales']);

    $pipeline = Pipeline::create([
        'name' => 'Sales Pipeline',
        'slug' => 'sales-pipeline',
        'type' => 'sales',
        'department_id' => $dept->id,
    ]);

    $stg1 = PipelineStage::create([
        'pipeline_id' => $pipeline->id,
        'name' => 'Stage 1',
        'slug' => 'stage-1',
        'sort_order' => 1,
    ]);

    $stg2 = PipelineStage::create([
        'pipeline_id' => $pipeline->id,
        'name' => 'Stage 2',
        'slug' => 'stage-2',
        'sort_order' => 2,
    ]);

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.pipelines.edit', ['pipeline' => $pipeline])
        ->call('swapStageOrder', $stg1->id, $stg2->id)
        ->assertHasNoErrors();

    $this->assertEquals(2, $stg1->fresh()->sort_order);
    $this->assertEquals(1, $stg2->fresh()->sort_order);
});

test('kanban board filters pipelines by selected team department', function () {
    $user = User::factory()->create();

    $deptSales = Department::create(['name' => 'Sales', 'slug' => 'sales']);
    $deptOps = Department::create(['name' => 'Operations', 'slug' => 'operations']);

    $teamSales = Team::create(['name' => 'Sales Team', 'slug' => 'sales-team', 'department_id' => $deptSales->id]);
    $teamOps = Team::create(['name' => 'Ops Team', 'slug' => 'ops-team', 'department_id' => $deptOps->id]);

    $user->teams()->attach([$teamSales->id, $teamOps->id]);

    $salesPipeline = Pipeline::create(['name' => 'Sales Pipeline', 'slug' => 'sales-pipeline', 'type' => 'sales', 'department_id' => $deptSales->id, 'is_active' => true]);
    Pipeline::create(['name' => 'Ops Pipeline', 'slug' => 'ops-pipeline', 'type' => 'operations', 'department_id' => $deptOps->id, 'is_active' => true]);

    // Select Sales Team - activePipelineId should auto-select to the sales pipeline
    Livewire::actingAs($user)
        ->test('pages::employee.leads.kanban')
        ->set('selectedTeamId', $teamSales->id)
        ->assertSet('activePipelineId', $salesPipeline->id)
        ->assertSee('Sales Pipeline')
        ->assertDontSee('Ops Pipeline');
});

test('kanban board shows all pipelines when no team selected', function () {
    $user = User::factory()->create();

    $dept = Department::create(['name' => 'Sales', 'slug' => 'sales']);
    Pipeline::create(['name' => 'Pipeline Alpha', 'slug' => 'pipeline-a', 'type' => 'sales', 'department_id' => $dept->id, 'is_active' => true]);
    Pipeline::create(['name' => 'Pipeline Beta', 'slug' => 'pipeline-b', 'type' => 'operations', 'department_id' => $dept->id, 'is_active' => true]);

    Livewire::actingAs($user)
        ->test('pages::employee.leads.kanban')
        ->set('selectedTeamId', null)
        ->assertSee('Pipeline Alpha')
        ->assertSee('Pipeline Beta');
});

test('authenticated employee can access lead create full page and submit lead', function () {
    $user = User::factory()->create();
    $dept = Department::create(['name' => 'Solar Sales', 'slug' => 'solar-sales']);
    $pipeline = Pipeline::create([
        'name' => 'Commercial Solar Pipeline',
        'slug' => 'commercial-solar-pipeline',
        'type' => 'sales',
        'department_id' => $dept->id,
        'is_active' => true,
    ]);

    $stage = PipelineStage::create([
        'pipeline_id' => $pipeline->id,
        'name' => 'Initial Contact',
        'slug' => 'initial-contact',
        'sort_order' => 1,
        'probability' => 25,
    ]);

    $this->actingAs($user)
        ->get(route('leads.create'))
        ->assertOk();

    Livewire::actingAs($user)
        ->test('pages::employee.leads.create')
        ->set('name', 'Apex Solar Park 10MW')
        ->set('pipeline_id', $pipeline->id)
        ->set('pipeline_stage_id', $stage->id)
        ->set('temperature', 'hot')
        ->set('priority', 'high')
        ->set('estimated_value', 5000000)
        ->call('saveLead')
        ->assertHasNoErrors()
        ->assertRedirect();

    $this->assertDatabaseHas('leads', [
        'name' => 'Apex Solar Park 10MW',
        'pipeline_id' => $pipeline->id,
        'pipeline_stage_id' => $stage->id,
        'temperature' => 'hot',
        'priority' => 'high',
        'estimated_value' => 5000000,
    ]);
});
