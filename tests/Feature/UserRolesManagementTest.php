<?php

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DepartmentSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('user role enum is defined and casts correctly on user model', function () {
    $user = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    expect($user->type)->toBe(UserRole::Employee);
    expect($user->type->label())->toBe('Employee');
    expect($user->isEmployee())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
    expect($user->isSuperAdmin())->toBeFalse();

    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    expect($admin->type)->toBe(UserRole::Admin);
    expect($admin->isAdmin())->toBeTrue();

    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    expect($superAdmin->type)->toBe(UserRole::SuperAdmin);
    expect($superAdmin->isSuperAdmin())->toBeTrue();
    expect($superAdmin->isAdmin())->toBeTrue();
});

test('spatie permission package correctly assigns and removes roles', function () {
    $user = User::factory()->create();

    $role = Role::create([
        'name' => 'Field Specialist',
        'slug' => 'field-specialist',
        'guard_name' => 'web',
    ]);

    // Assign via Spatie
    $user->assignRole($role);

    expect($user->hasRole('field-specialist'))->toBeTrue();
    expect($user->hasRole('Field Specialist'))->toBeTrue();
    expect($user->roles)->toHaveCount(1);
    expect($role->users)->toHaveCount(1);

    // Remove via Spatie
    $user->removeRole($role);

    $user->refresh();
    expect($user->hasRole('field-specialist'))->toBeFalse();
    expect($user->roles)->toHaveCount(0);
});

test('user seeder assigns employee role to all users by default and super admin to executives', function () {
    $this->seed([
        DepartmentSeeder::class,
        RoleSeeder::class,
        UserSeeder::class,
    ]);

    $allUsers = User::all();
    expect($allUsers)->not->toBeEmpty();

    // Verify EVERY user has the employee role
    foreach ($allUsers as $user) {
        expect($user->hasRole('employee'))->toBeTrue();
    }

    // Verify Ajay Mundada has both employee and super-administrator
    $ajay = User::where('email', 'ajaymundada@nivaecotech.com')->first();
    expect($ajay)->not->toBeNull();
    expect($ajay->hasRole('employee'))->toBeTrue();
    expect($ajay->hasRole('super-administrator'))->toBeTrue();
    expect($ajay->isSuperAdmin())->toBeTrue();
});

test('user roles management page is accessible only to administrators', function () {
    $this->seed([DepartmentSeeder::class, RoleSeeder::class]);

    $employee = User::factory()->create(['type' => UserRole::Employee]);
    $employee->assignRole('employee');

    $admin = User::factory()->create(['type' => UserRole::Admin]);
    $admin->assignRole('admin');

    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $superAdmin->assignRole('super-administrator');

    // Guest redirected to login
    $this->get(route('user-roles.index'))->assertRedirect(route('login'));

    // Employee gets 403 Forbidden
    $this->actingAs($employee)
        ->get(route('user-roles.index'))
        ->assertForbidden();

    // Admin has access
    $this->actingAs($admin)
        ->get(route('user-roles.index'))
        ->assertSuccessful();

    // Super Admin has access
    $this->actingAs($superAdmin)
        ->get(route('user-roles.index'))
        ->assertSuccessful();
});

test('user roles management livewire component renders grouped by roles and supports search', function () {
    $this->seed([DepartmentSeeder::class, RoleSeeder::class]);

    $superAdmin = User::factory()->create([
        'name' => 'Master Super Admin',
        'type' => UserRole::SuperAdmin,
    ]);
    $superAdmin->assignRole('super-administrator');

    $employeeUser = User::factory()->create([
        'name' => 'Alice Engineer',
        'type' => UserRole::Employee,
    ]);
    $employeeUser->assignRole('employee');

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.user-roles.index')
        ->assertSee('User Role Management')
        ->assertSee('Employee')
        ->assertSee('Super Administrator')
        ->assertSee('Alice Engineer')
        ->assertSee('Master Super Admin')
        ->set('search', 'Alice')
        ->assertSee('Alice Engineer');
});

test('admin can assign a user to a role and remove a role via livewire component', function () {
    $this->seed([DepartmentSeeder::class, RoleSeeder::class]);

    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $superAdmin->assignRole('super-administrator');

    $user = User::factory()->create(['name' => 'Charlie Bob', 'type' => UserRole::Employee]);
    $user->assignRole('employee');

    $adminRole = Role::where('slug', 'admin')->first();
    expect($adminRole)->not->toBeNull();

    expect($user->hasRole('admin'))->toBeFalse();

    // Assign role
    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.user-roles.index')
        ->call('openAssignModal', $adminRole->id)
        ->set('assignRoleId', $adminRole->id)
        ->set('assignUserId', $user->id)
        ->call('assignRoleToUser')
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->hasRole('admin'))->toBeTrue();

    // Remove role
    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.user-roles.index')
        ->call('removeRoleFromUser', $user->id, $adminRole->id)
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->hasRole('admin'))->toBeFalse();
});

test('safeguards prevent removing the only super administrator', function () {
    $this->seed([DepartmentSeeder::class, RoleSeeder::class]);

    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $superAdmin->assignRole('super-administrator');

    $superAdminRole = Role::whereIn('slug', ['super-administrator', 'super-admin'])->first();

    // Trying to remove self as Super Admin
    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.user-roles.index')
        ->call('removeRoleFromUser', $superAdmin->id, $superAdminRole->id);

    $superAdmin->refresh();
    expect($superAdmin->hasRole('super-administrator'))->toBeTrue();
});
