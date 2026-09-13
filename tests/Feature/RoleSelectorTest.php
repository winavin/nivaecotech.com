<?php

use App\Enums\UserType;
use App\Livewire\RoleSelector;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('user with single role does not see role selector in admin sidebar', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create([
        'type' => UserType::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);

    expect($user->hasMultipleRoles())->toBeFalse();

    Livewire::actingAs($user)
        ->test(RoleSelector::class)
        ->assertDontSeeHtml('<select');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertDontSee('Select Role');
});

test('user with multiple roles sees role selector in admin sidebar', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $hrRole = Role::create(['name' => 'Human Resource Manager', 'slug' => 'human-resource-manager']);

    $user = User::factory()->create([
        'type' => UserType::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);
    $user->assignRole($hrRole);

    expect($user->hasMultipleRoles())->toBeTrue();

    Livewire::actingAs($user)
        ->test(RoleSelector::class)
        ->assertSee('Human Resource Manager')
        ->assertSee('Super Admin');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Human Resource Manager')
        ->assertSee('Super Admin');
});

test('switching role in role selector updates session and reloads', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $hrRole = Role::create(['name' => 'Human Resource Manager', 'slug' => 'human-resource-manager']);

    $user = User::factory()->create([
        'type' => UserType::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);
    $user->assignRole($hrRole);

    Livewire::actingAs($user)
        ->test(RoleSelector::class)
        ->set('selectedRoleId', $hrRole->id)
        ->assertDispatched('role-switched');

    expect(session('current_role_id'))->toBe($hrRole->id);
    expect($user->currentRole()->id)->toBe($hrRole->id);
});

test('sidebar shows only options for active role when switching between roles', function () {
    $deptHR = Department::create(['name' => 'Human Resource', 'slug' => 'human-resource']);
    $deptSales = Department::create(['name' => 'Sales', 'slug' => 'sales']);

    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $hrRole = Role::create([
        'name' => 'Human Resource Manager',
        'slug' => 'human-resource-manager',
        'department_id' => $deptHR->id,
    ]);
    $salesRole = Role::create([
        'name' => 'Sales Coordinator',
        'slug' => 'sales-coordinator',
        'department_id' => $deptSales->id,
    ]);

    $user = User::factory()->create([
        'type' => UserType::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);
    $user->assignRole($hrRole);
    $user->assignRole($salesRole);

    // 1. Activate HR role
    $user->switchRole($hrRole);

    $this->actingAs($user)
        ->withSession(['current_role_id' => $hrRole->id])
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee(route('users.index'), false)
        ->assertSee(route('teams.index'), false)
        ->assertSee(route('tree-view.index'), false)
        ->assertDontSee(route('pipelines.index'), false)
        ->assertDontSee(route('products.index'), false)
        ->assertDontSee(route('leads.index'), false);

    // 2. Activate Sales role
    $user->switchRole($salesRole);

    $this->actingAs($user)
        ->withSession(['current_role_id' => $salesRole->id])
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee(route('leads.index'), false)
        ->assertSee(route('client-businesses.index'), false)
        ->assertSee(route('pipelines.index'), false)
        ->assertSee(route('products.index'), false)
        ->assertDontSee(route('users.index'), false)
        ->assertDontSee(route('departments.index'), false)
        ->assertDontSee(route('roles.index'), false);

    // 3. Activate Super Admin role
    $user->switchRole($superAdminRole);

    $this->actingAs($user)
        ->withSession(['current_role_id' => $superAdminRole->id])
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee(route('users.index'), false)
        ->assertSee(route('teams.index'), false)
        ->assertSee(route('pipelines.index'), false)
        ->assertSee(route('products.index'), false)
        ->assertSee(route('departments.index'), false)
        ->assertSee(route('roles.index'), false)
        ->assertSee(route('tree-view.index'), false);
});
