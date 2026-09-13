<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('user with can_login set to false cannot log in and receives contact administrator error', function () {
    $user = User::factory()->create([
        'email' => 'inactive.login@example.com',
        'password' => Hash::make('secret12345'),
        'can_login' => false,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'inactive.login@example.com',
        'password' => 'secret12345',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Kindly contact administrator, your login is not active.',
    ]);
    $this->assertGuest();
});

test('user with can_login set to true can authenticate successfully', function () {
    $user = User::factory()->create([
        'email' => 'active.login@example.com',
        'password' => Hash::make('secret12345'),
        'can_login' => true,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'active.login@example.com',
        'password' => 'secret12345',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
});

test('authenticated user whose can_login is disabled is logged out by status middleware', function () {
    $user = User::factory()->create([
        'can_login' => false,
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors([
        'email' => 'Kindly contact administrator, your login is not active.',
    ]);
    $this->assertGuest();
});
