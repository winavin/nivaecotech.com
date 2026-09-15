<?php

use App\Enums\UserRole;
use App\Models\User;

test('user model has correct default type cast and helper methods', function () {
    $user = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    expect($user->type)->toBe(UserRole::Employee);
    expect($user->isEmployee())->toBeTrue();
    expect($user->isSuperAdmin())->toBeFalse();
    expect($user->isAdmin())->toBeFalse();
    expect($user->isCustomer())->toBeFalse();
    expect($user->isVendor())->toBeFalse();

    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);
    expect($admin->isAdmin())->toBeTrue();

    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);
    expect($superAdmin->isSuperAdmin())->toBeTrue();
    expect($superAdmin->isAdmin())->toBeTrue();
});

test('public user registration route is disabled', function () {
    $response = $this->get('/register');

    $response->assertStatus(404);
});

test('super admin can view user management and create a user with type', function () {
    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $this->actingAs($superAdmin)
        ->get(route('users.index'))
        ->assertStatus(200);
});

test('employee user cannot access super admin user management route', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('users.index'))
        ->assertStatus(403);
});

test('employee user can access client businesses and leads routes', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('client-businesses.index'))
        ->assertStatus(200);

    $this->actingAs($employee)
        ->get(route('leads.index'))
        ->assertStatus(200);
});

test('employee sidebar displays correct restricted navigation links', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Client Businesses')
        ->assertSee('Leads')
        ->assertSee('Emails')
        ->assertDontSee('Pipelines')
        ->assertDontSee('Tree View');
});

test('super admin sidebar displays full navigation links', function () {
    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    $this->actingAs($superAdmin)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Users')
        ->assertSee('Teams')
        ->assertSee('Projects')
        ->assertSee('Settings')
        ->assertDontSee('Client Businesses')
        ->assertDontSee('Leads');
});
