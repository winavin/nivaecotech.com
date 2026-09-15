<?php

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('super admin and admin can render livewire users index, create, and edit pages', function () {
    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $regularUser = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    // Super Admin checks
    $this->actingAs($superAdmin)->get(route('users.index'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(route('users.create'))->assertStatus(200);
    $this->actingAs($superAdmin)->get(route('users.edit', $regularUser->id))->assertStatus(200);

    // Admin checks
    $this->actingAs($admin)->get(route('users.index'))->assertStatus(200);
    $this->actingAs($admin)->get(route('users.create'))->assertStatus(200);
    $this->actingAs($admin)->get(route('users.edit', $regularUser->id))->assertStatus(200);
});

test('non-admin is forbidden from rendering users index, create, and edit pages', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $targetUser = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)->get(route('users.index'))->assertStatus(403);
    $this->actingAs($employee)->get(route('users.create'))->assertStatus(403);
    $this->actingAs($employee)->get(route('users.edit', $targetUser->id))->assertStatus(403);
});

test('sidebar shows users link for super admin and admin, hides for non-admin', function () {
    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $this->actingAs($superAdmin)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee(route('users.index'), false);

    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee(route('users.index'), false);

    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertDontSee(route('users.index'), false);
});

test('admin can create user via dedicated livewire create page and slug is generated', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.create')
        ->set('name', 'Alice Tester')
        ->set('email', 'alice@example.com')
        ->set('mobile', '+919876543210')
        ->set('type', 'employee')
        ->set('status', 'onboarding')
        ->set('can_login', true)
        ->set('password', 'password123')
        ->call('createUser')
        ->assertHasNoErrors()
        ->assertRedirect();

    $user = User::where('email', 'alice@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->name)->toBe('Alice Tester');
    expect($user->slug)->toBe('alice-tester');
    expect($user->mobile)->toBe('+919876543210');
    expect($user->can_login)->toBeTrue();
});

test('admin can create user with mobile only and auto-generate slug', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.create')
        ->set('name', 'Bob Mobile Only')
        ->set('email', '')
        ->set('mobile', '+919876543211')
        ->set('type', 'employee')
        ->set('status', 'active')
        ->set('can_login', true)
        ->set('password', 'password123')
        ->call('createUser')
        ->assertHasNoErrors();

    $user = User::where('mobile', '+919876543211')->first();
    expect($user)->not->toBeNull();
    expect($user->name)->toBe('Bob Mobile Only');
    expect($user->slug)->toBe('bob-mobile-only');
    expect($user->email)->toBeNull();
});

test('admin can create user with can_login false without password', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.create')
        ->set('name', 'No Login User')
        ->set('email', 'nologin@example.com')
        ->set('can_login', false)
        ->set('password', '')
        ->call('createUser')
        ->assertHasNoErrors();

    $user = User::where('email', 'nologin@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->can_login)->toBeFalse();
    expect($user->password)->toBeNull();
});

test('admin can generate strong randomized password on create page', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $component = Livewire::actingAs($admin)
        ->test('pages::super-admin.users.create')
        ->call('generateRandomPassword', 14);

    $generatedPassword = $component->get('password');
    expect($generatedPassword)->toHaveLength(14);
    expect($generatedPassword)->toMatch('/[A-Z]/');
    expect($generatedPassword)->toMatch('/[a-z]/');
    expect($generatedPassword)->toMatch('/[0-9]/');
    expect($generatedPassword)->toMatch('/[!@#$%^&*()\-_=+]/');
});

test('admin can update user profile and can_login privilege on edit page', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $targetUser = User::factory()->create([
        'name' => 'Original Name',
        'can_login' => true,
        'type' => UserRole::Employee,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.edit', ['user' => $targetUser])
        ->assertSet('can_login', true)
        ->set('name', 'Updated Name')
        ->set('can_login', false)
        ->call('saveUser')
        ->assertHasNoErrors();

    $fresh = $targetUser->fresh();
    expect($fresh->name)->toBe('Updated Name');
    expect($fresh->slug)->toBe('updated-name');
    expect($fresh->can_login)->toBeFalse();
});

test('admin cannot edit super admin user account', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $this->actingAs($admin)
        ->get(route('users.edit', $superAdmin->id))
        ->assertStatus(403);
});

test('super admin can edit super admin user account', function () {
    $superAdmin1 = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $superAdmin2 = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $this->actingAs($superAdmin1)
        ->get(route('users.edit', $superAdmin2->id))
        ->assertStatus(200);
});

test('admin can assign and detach roles for a user from index page', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $regularRole = Role::create(['name' => 'Support Rep', 'slug' => 'support-rep']);
    $targetUser = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('openAssignRoleModal', $targetUser->id)
        ->set('selectedRoleId', $regularRole->id)
        ->call('assignRole')
        ->assertHasNoErrors();

    expect($targetUser->fresh()->hasRole($regularRole))->toBeTrue();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('detachRole', $targetUser->id, $regularRole->id)
        ->assertHasNoErrors();

    expect($targetUser->fresh()->hasRole($regularRole))->toBeFalse();
});

test('admin cannot delete self or super admin user', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $admin->id);

    expect(User::where('id', $admin->id)->exists())->toBeTrue();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $superAdmin->id);

    expect(User::where('id', $superAdmin->id)->exists())->toBeTrue();
});

test('admin can delete regular user', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $regularUser = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $regularUser->id);

    expect(User::where('id', $regularUser->id)->exists())->toBeFalse();
});
