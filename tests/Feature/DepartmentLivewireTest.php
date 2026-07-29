<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('super admin can render livewire departments page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $this->actingAs($user)
        ->get('/departments')
        ->assertStatus(200);
});

test('non super admin is forbidden from rendering livewire departments page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/departments')
        ->assertStatus(403);
});

test('sidebar shows departments link for super admin and hides for non super admin', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $this->actingAs($superAdmin)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertSee(route('departments.index'), false);

    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertDontSee(route('departments.index'), false);
});

test('super admin can create department via livewire component', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    Livewire::actingAs($user)
        ->test('pages::departments')
        ->set('name', 'Engineering Department')
        ->set('description', 'Core software development department')
        ->call('saveDepartment')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('departments', [
        'name' => 'Engineering Department',
        'slug' => 'engineering-department',
    ]);
});

test('super admin can edit department via livewire component', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $dept = Department::create(['name' => 'Old Department Name', 'slug' => 'old-department-name']);

    Livewire::actingAs($user)
        ->test('pages::departments')
        ->call('openEditModal', $dept->id)
        ->set('name', 'Updated Department Name')
        ->call('saveDepartment')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('departments', [
        'id' => $dept->id,
        'name' => 'Updated Department Name',
        'slug' => 'updated-department-name',
    ]);
});

test('super admin can delete department via livewire component when no roles exist', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $dept = Department::create(['name' => 'Temporary Department', 'slug' => 'temp-department']);

    Livewire::actingAs($user)
        ->test('pages::departments')
        ->call('deleteDepartment', $dept->id);

    $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
});

test('super admin cannot delete department if roles belong to it', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $dept = Department::create(['name' => 'Core Department', 'slug' => 'core-department']);
    Role::create(['name' => 'Developer', 'slug' => 'developer', 'department_id' => $dept->id]);

    Livewire::actingAs($user)
        ->test('pages::departments')
        ->call('deleteDepartment', $dept->id);

    $this->assertDatabaseHas('departments', ['id' => $dept->id]);
});
