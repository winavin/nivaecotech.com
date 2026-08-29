<?php

use App\Enums\UserStatus;
use App\Models\User;
use Livewire\Livewire;

test('guest is redirected from onboarding page to login', function () {
    $response = $this->get(route('onboarding'));

    $response->assertRedirect(route('login'));
});

test('active user is redirected from onboarding page to dashboard', function () {
    $user = User::factory()->active()->create();

    $response = $this->actingAs($user)->get(route('onboarding'));

    $response->assertRedirect(route('dashboard'));
});

test('onboarding user is redirected from dashboard to onboarding page', function () {
    $user = User::factory()->onboarding()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('onboarding'));
});

test('onboarding user can view onboarding form with prefilled email', function () {
    $user = User::factory()->onboarding()->create([
        'name' => 'New User',
        'email' => 'newuser@nivaecotech.com',
    ]);

    $this->actingAs($user);

    Livewire::test('pages::auth.onboarding')
        ->assertSet('name', 'New User')
        ->assertSet('email', 'newuser@nivaecotech.com')
        ->assertStatus(200);
});

test('onboarding user can complete onboarding form and activate their account', function () {
    $user = User::factory()->onboarding()->create([
        'name' => 'John Doe',
        'email' => 'john.doe@nivaecotech.com',
    ]);

    $this->actingAs($user);

    Livewire::test('pages::auth.onboarding')
        ->set('name', 'Johnathan Doe')
        ->set('mobile', '9876543210')
        ->set('address_line_1', '123 Tech Park')
        ->set('city', 'Pune')
        ->set('state', 'Maharashtra')
        ->set('postal_code', '411001')
        ->call('completeOnboarding')
        ->assertRedirect(route('dashboard', absolute: false));

    $user->refresh();

    expect($user->name)->toBe('Johnathan Doe');
    expect($user->mobile)->toBe('9876543210');
    expect($user->status)->toBe(UserStatus::Active);
    expect($user->isActive())->toBeTrue();

    $detail = $user->detail;
    expect($detail)->not->toBeNull();
    expect($detail->address_line_1)->toBe('123 Tech Park');
    expect($detail->city)->toBe('Pune');
    expect($detail->state)->toBe('Maharashtra');
    expect($detail->postal_code)->toBe('411001');
});

test('inactive or suspended user is logged out with error by middleware', function () {
    $user = User::factory()->suspended()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});
