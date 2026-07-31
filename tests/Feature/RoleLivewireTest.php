<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('super admin can render livewire roles page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $this->actingAs($user)
        ->get('/roles')
        ->assertStatus(200);
});

test('non super admin is forbidden from rendering livewire roles page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/roles');
    $response->assertStatus(403);
});

test('super admin can create role with department and parent role via livewire component', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $dept = Department::factory()->create();
    $parentRole = Role::create(['name' => 'Lead Manager', 'slug' => 'lead-manager']);

    Livewire::actingAs($user)
        ->test('pages::super-admin.roles.index')
        ->set('roleName', 'Operations Specialist')
        ->set('roleDescription', 'Manages operations')
        ->set('roleDepartmentId', $dept->id)
        ->set('parentRoleId', $parentRole->id)
        ->call('saveRole')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('roles', [
        'slug' => 'operations-specialist',
        'department_id' => $dept->id,
        'parent_role_id' => $parentRole->id,
    ]);
});

test('sidebar shows roles link for super admin and hides for non super admin', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $this->actingAs($superAdmin)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertSee(route('roles.index'), false);

    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertDontSee(route('roles.index'), false);
});

test('super admin role cannot be edited or deleted via livewire', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    Livewire::actingAs($user)
        ->test('pages::super-admin.roles.index')
        ->call('openEditRoleModal', $superAdminRole->id)
        ->assertSet('editingRoleId', null)
        ->call('deleteRole', $superAdminRole->id);

    $this->assertDatabaseHas('roles', ['id' => $superAdminRole->id]);
});
