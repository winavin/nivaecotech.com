<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated user can list roles via API', function () {
    $user = User::factory()->create();
    Role::create(['name' => 'Admin', 'slug' => 'admin']);

    $response = $this->actingAs($user)->getJson('/api/roles');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'slug'],
            ],
        ]);
});

test('can create role via API', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson('/api/roles', [
        'name' => 'Project Manager',
        'slug' => 'project-manager',
        'description' => 'Manages project lifecycle',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Project Manager');

    $this->assertDatabaseHas('roles', ['slug' => 'project-manager']);
});

test('assigning user to role via API succeeds', function () {
    $admin = User::factory()->create();
    $targetUser = User::factory()->create();
    $role = Role::create(['name' => 'Lead Architect', 'slug' => 'lead-architect']);

    $assignResponse = $this->actingAs($admin)->postJson("/api/roles/{$role->id}/assign", [
        'user_id' => $targetUser->id,
    ]);

    $assignResponse->assertStatus(200);
    expect($targetUser->fresh()->hasRole('lead-architect'))->toBeTrue();
});

test('detaching user from role via API succeeds', function () {
    $admin = User::factory()->create();
    $targetUser = User::factory()->create();
    $role = Role::create(['name' => 'Consultant', 'slug' => 'consultant']);

    $targetUser->assignRole($role);
    expect($targetUser->hasRole('consultant'))->toBeTrue();

    $response = $this->actingAs($admin)->postJson("/api/roles/{$role->id}/detach", [
        'user_id' => $targetUser->id,
    ]);

    $response->assertStatus(200);
    expect($targetUser->fresh()->hasRole('consultant'))->toBeFalse();
});
