<?php

use App\Enums\UserRole;
use App\Livewire\TeamSelector;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('user belonging to no teams does not see team selector', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);

    expect($user->teams)->toHaveCount(0);

    Livewire::actingAs($user)
        ->test(TeamSelector::class)
        ->assertDontSeeHtml('<select');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertDontSee('Select Team');
});

test('user belonging to only one team does not see team selector', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);

    $team = Team::factory()->create(['name' => 'Solar Alpha Team']);
    $user->teams()->attach($team->id);

    expect($user->fresh()->teams)->toHaveCount(1);

    Livewire::actingAs($user)
        ->test(TeamSelector::class)
        ->assertDontSeeHtml('<select');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertDontSee('Select Team');
});

test('user belonging to multiple teams sees team selector in sidebar', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $user = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);
    $user->assignRole($superAdminRole);

    $team1 = Team::factory()->create(['name' => 'Solar Alpha Team']);
    $team2 = Team::factory()->create(['name' => 'Solar Beta Team']);
    $user->teams()->attach([$team1->id, $team2->id]);

    expect($user->fresh()->teams)->toHaveCount(2);

    Livewire::actingAs($user)
        ->test(TeamSelector::class)
        ->assertSee('Solar Alpha Team')
        ->assertSee('Solar Beta Team');

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Solar Alpha Team')
        ->assertSee('Solar Beta Team');
});
