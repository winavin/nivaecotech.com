<?php

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('global role can be created and assigned to a user', function () {
    $user = User::factory()->create();

    $role = Role::create([
        'name' => 'Super Admin',
        'slug' => 'super-admin',
    ]);

    $user->assignRole($role);

    expect($user->hasRole('super-admin'))->toBeTrue();
    expect($user->roles)->toHaveCount(1);
    expect($user->roles->first()->id)->toBe($role->id);
});

test('department-specific role can be assigned to a user', function () {
    $user = User::factory()->create();
    $dept = Department::create([
        'name' => 'Sales Department',
        'slug' => 'sales-dept',
    ]);

    $role = Role::create([
        'name' => 'Sales Lead',
        'slug' => 'sales-lead',
        'department_id' => $dept->id,
    ]);

    $user->assignRole($role);

    expect($user->hasRole('sales-lead', $dept))->toBeTrue();
    expect($user->getRolesForDepartment($dept))->toHaveCount(1);
});

test('user can have multiple roles across multiple departments or globally', function () {
    $user = User::factory()->create();

    $deptA = Department::create(['name' => 'Alpha', 'slug' => 'alpha']);
    $deptB = Department::create(['name' => 'Beta', 'slug' => 'beta']);

    $globalRole = Role::create(['name' => 'Audit Officer', 'slug' => 'audit-officer']);
    $deptARole = Role::create(['name' => 'Scrum Master', 'slug' => 'scrum-master', 'department_id' => $deptA->id]);
    $deptBRole = Role::create(['name' => 'Product Owner', 'slug' => 'product-owner', 'department_id' => $deptB->id]);

    $user->assignRole($globalRole);
    $user->assignRole($deptARole);
    $user->assignRole($deptBRole);

    expect($user->hasRole('audit-officer'))->toBeTrue();
    expect($user->hasRole('scrum-master', $deptA))->toBeTrue();
    expect($user->hasRole('product-owner', $deptB))->toBeTrue();

    expect($user->hasRole('scrum-master', $deptB))->toBeFalse();

    expect($user->getRolesForDepartment($deptA))->toHaveCount(1);
    expect($user->getRolesForDepartment($deptB))->toHaveCount(1);
});
