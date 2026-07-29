<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('super admin can render livewire tree view page', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create();
    $user->assignRole($superAdminRole);

    $this->actingAs($user)
        ->get('/tree-view')
        ->assertStatus(200);
});

test('non super admin is forbidden from rendering livewire tree view page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/tree-view')
        ->assertStatus(403);
});

test('sidebar shows tree view link for super admin', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $this->actingAs($superAdmin)
        ->get('/dashboard')
        ->assertStatus(200)
        ->assertSee(route('tree-view.index'), false);
});
