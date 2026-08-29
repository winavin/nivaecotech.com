<?php

use App\Enums\UserStatus;
use App\Models\User;
use App\Services\Auth\MailAuthService;
use Illuminate\Support\Facades\Hash;
use Mockery\MockInterface;

test('non existing user cannot log in and receives invalid credentials', function () {
    $response = $this->post(route('login.store'), [
        'email' => 'nonexistent@example.com',
        'password' => 'some-password',
    ]);

    $response->assertSessionHasErrorsIn('email');
    $this->assertGuest();
});

test('existing user authenticates via mail service when smtp succeeds', function () {
    $user = User::factory()->create([
        'email' => 'existing@example.com',
        'password' => Hash::make('old-local-password'),
        'status' => UserStatus::Active,
    ]);

    // Mock MailAuthService to simulate successful SMTP authentication
    $this->mock(MailAuthService::class, function (MockInterface $mock) use ($user) {
        $mock->shouldReceive('authenticate')
            ->atLeast()->once()
            ->with('existing@example.com', 'new-smtp-password')
            ->andReturnUsing(function ($email, $password) use ($user) {
                $user->password = Hash::make($password);
                $user->save();

                return $user;
            });
    });

    $response = $this->post(route('login.store'), [
        'email' => 'existing@example.com',
        'password' => 'new-smtp-password',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
});

test('existing user falls back to default database password when smtp login fails', function () {
    $user = User::factory()->create([
        'email' => 'fallback@example.com',
        'password' => Hash::make('correct-local-password'),
        'status' => UserStatus::Active,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'fallback@example.com',
        'password' => 'correct-local-password',
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
});

test('existing user cannot authenticate when both smtp and default password fail', function () {
    $user = User::factory()->create([
        'email' => 'wrongpass@example.com',
        'password' => Hash::make('correct-local-password'),
        'status' => UserStatus::Active,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'wrongpass@example.com',
        'password' => 'totally-wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('email');
    $this->assertGuest();
});

test('first time onboarding user logging in is redirected to onboarding form by status middleware', function () {
    $user = User::factory()->onboarding()->create([
        'email' => 'newhire@nivaecotech.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'newhire@nivaecotech.com',
        'password' => 'password123',
    ]);

    $this->assertAuthenticatedAs($user);

    // Navigating to dashboard should be intercepted and redirected to onboarding
    $dashResponse = $this->get(route('dashboard'));
    $dashResponse->assertRedirect(route('onboarding'));
});
