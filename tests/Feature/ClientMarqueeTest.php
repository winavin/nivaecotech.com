<?php

use App\Models\ClientBusiness;
use App\Models\User;
use Database\Seeders\ClientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('client_businesses table has show_on_welcome boolean column', function () {
    expect(Schema::hasColumn('client_businesses', 'show_on_welcome'))->toBeTrue();
});

test('client seeder creates welcome clients with logos and responsive images', function () {
    $this->seed(ClientSeeder::class);

    $welcomeClients = ClientBusiness::query()->showOnWelcome()->get();
    expect($welcomeClients->count())->toBeGreaterThanOrEqual(32);

    $apex = ClientBusiness::where('name', 'Apex Infra Solutions Private Limited')->first();
    expect($apex)->not->toBeNull()
        ->and($apex->show_on_welcome)->toBeFalse();

    $menon = ClientBusiness::where('name', 'Menon Pistons')->first();
    expect($menon)->not->toBeNull()
        ->and($menon->show_on_welcome)->toBeTrue()
        ->and($menon->hasMedia('logo'))->toBeTrue();

    $logoMedia = $menon->getFirstMedia('logo');
    expect($logoMedia->hasResponsiveImages())->toBeTrue()
        ->and($logoMedia->responsiveImages()->files)->not->toBeEmpty();
});

test('client marquee component renders only clients flagged with show_on_welcome', function () {
    $this->seed(ClientSeeder::class);

    // Create a client not on welcome page
    $hiddenClient = ClientBusiness::create([
        'name' => 'Hidden Industry Corp',
        'show_on_welcome' => false,
    ]);

    Livewire::test('pages::guest.welcome.client-marquee')
        ->assertSee('Menon Pistons')
        ->assertSee('Sanstar')
        ->assertSee('Finolex Plasson')
        ->assertDontSee('Hidden Industry Corp')
        ->assertDontSee('Apex Infra Solutions Private Limited');
});

test('client marquee renders responsive images with srcset attributes', function () {
    $this->seed(ClientSeeder::class);

    $response = $this->get(route('home'));
    $response->assertOk()
        ->assertSee('Trusted by 200+ Leading Industrial Enterprises Across India', false)
        ->assertSee('Menon Pistons', false)
        ->assertSee('srcset', false)
        ->assertSee('responsive-images', false);
});

test('authenticated user can create client business with show_on_welcome flag in crm', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::employee.client-businesses.index')
        ->set('name', 'Solar Tech Global Ltd')
        ->set('email', 'info@solartechglobal.com')
        ->set('show_on_welcome', true)
        ->call('saveBusiness')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('client_businesses', [
        'name' => 'Solar Tech Global Ltd',
        'show_on_welcome' => true,
    ]);
});
