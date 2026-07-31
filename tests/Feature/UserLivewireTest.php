<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('super admin can render livewire users page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $this->actingAs($user)
        ->get('/users')
        ->assertStatus(200);
});

test('non super admin is forbidden from rendering livewire users page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/users')
        ->assertStatus(403);
});

test('sidebar shows users link for super admin and hides for non super admin', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $this->actingAs($superAdmin)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertSee(route('users.index'), false);

    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertDontSee(route('users.index'), false);
});

test('super admin can create user via livewire component', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    Livewire::actingAs($user)
        ->test('pages::super-admin.users.index')
        ->set('createName', 'Alice Tester')
        ->set('createEmail', 'alice@example.com')
        ->set('createMobile', '+919876543210')
        ->set('createPassword', 'password123')
        ->call('createUser')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'name' => 'Alice Tester',
        'email' => 'alice@example.com',
        'mobile' => '+919876543210',
    ]);
});

test('super admin can create user with mobile number and without email address', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    Livewire::actingAs($user)
        ->test('pages::super-admin.users.index')
        ->set('createName', 'Bob Mobile Only')
        ->set('createEmail', '')
        ->set('createMobile', '+919876543211')
        ->set('createPassword', 'password123')
        ->call('createUser')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'name' => 'Bob Mobile Only',
        'email' => null,
        'mobile' => '+919876543211',
    ]);
});

test('super admin can assign and detach roles for a user', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $admin = User::factory()->create();
    $admin->assignRole($superAdminRole);

    $regularRole = Role::create(['name' => 'Support Rep', 'slug' => 'support-rep']);
    $targetUser = User::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('openAssignRoleModal', $targetUser->id)
        ->set('selectedRoleId', $regularRole->id)
        ->call('assignRole')
        ->assertHasNoErrors();

    $this->assertTrue($targetUser->fresh()->hasRole($regularRole));

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('detachRole', $targetUser->id, $regularRole->id)
        ->assertHasNoErrors();

    $this->assertFalse($targetUser->fresh()->hasRole($regularRole));
});

test('super admin cannot delete self or super admin user', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $admin = User::factory()->create();
    $admin->assignRole($superAdminRole);

    $otherAdmin = User::factory()->create();
    $otherAdmin->assignRole($superAdminRole);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $admin->id);

    $this->assertDatabaseHas('users', ['id' => $admin->id]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $otherAdmin->id);

    $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
});

test('super admin can delete regular user', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $admin = User::factory()->create();
    $admin->assignRole($superAdminRole);

    $regularUser = User::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.users.index')
        ->call('deleteUser', $regularUser->id);

    $this->assertDatabaseMissing('users', ['id' => $regularUser->id]);
});
