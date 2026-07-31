<?php

use App\Models\Pipeline;
use App\Models\Product;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('seeders create sales teams hierarchy, products, and associations', function () {
    $this->seed(DatabaseSeeder::class);

    // Verify all 7 users exist
    expect(User::where('name', 'like', '%Ajay%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Pravesh%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Santosh%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Jayesh%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Dev%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Shriram%')->exists())->toBeTrue();
    expect(User::where('name', 'like', '%Deeksha%')->orWhere('name', 'like', '%Diksha%')->exists())->toBeTrue();

    // Verify 2 sales teams exist
    $rooftopTeam = Team::where('name', 'Rooftop Solar Sales Team')->first();
    $openAccessTeam = Team::where('name', 'Open Access Sales Team')->first();

    expect($rooftopTeam)->not->toBeNull();
    expect($openAccessTeam)->not->toBeNull();
    expect(Team::count())->toBe(4);

    // Verify Rooftop Team hierarchy: Ajay -> Pravesh -> Santosh -> Jayesh -> Dev
    $rooftopRootNode = $rooftopTeam->rootNodes->first();
    expect($rooftopRootNode->user->name)->toContain('Ajay');

    $praveshNode = $rooftopRootNode->children->first();
    expect($praveshNode->user->name)->toContain('Pravesh');

    $santoshNode = $praveshNode->children->first();
    expect($santoshNode->user->name)->toContain('Santosh');

    $jayeshNode = $santoshNode->children->first();
    expect($jayeshNode->user->name)->toContain('Jayesh');

    $devNode = $jayeshNode->children->first();
    expect($devNode->user->name)->toContain('Dev');

    // Verify Open Access Team hierarchy: Ajay -> Pravesh -> Shriram -> Dev + Diksha
    $oaRootNode = $openAccessTeam->rootNodes->first();
    expect($oaRootNode->user->name)->toContain('Ajay');

    $oaPraveshNode = $oaRootNode->children->first();
    expect($oaPraveshNode->user->name)->toContain('Pravesh');

    $oaShriramNode = $oaPraveshNode->children->first();
    expect($oaShriramNode->user->name)->toContain('Shriram');

    expect($oaShriramNode->children)->toHaveCount(2);

    // Verify 4 products with category "Solar Projects"
    expect(Product::count())->toBe(4);
    expect(Product::where('category', 'Solar Projects')->count())->toBe(4);

    $rooftopNew = Product::where('name', 'Rooftop: New')->first();
    $openAccessNew = Product::where('name', 'Open Access: New')->first();
    $rooftopMaint = Product::where('name', 'Rooftop: Maintenence')->first();
    $openAccessMaint = Product::where('name', 'Open Access: Maintenence')->first();

    expect($rooftopNew)->not->toBeNull();
    expect($openAccessNew)->not->toBeNull();
    expect($rooftopMaint)->not->toBeNull();
    expect($openAccessMaint)->not->toBeNull();

    // Verify pipeline team association
    $salesPipeline = Pipeline::where('type', 'sales')->first();
    expect($salesPipeline->teams->pluck('id'))->toContain($rooftopTeam->id);
    expect($salesPipeline->teams->pluck('id'))->toContain($openAccessTeam->id);

    // Verify product team associations
    expect($rooftopTeam->products->pluck('id'))->toContain($rooftopNew->id);
    expect($rooftopTeam->products->pluck('id'))->toContain($rooftopMaint->id);
    expect($openAccessTeam->products->pluck('id'))->toContain($openAccessNew->id);
    expect($openAccessTeam->products->pluck('id'))->toContain($openAccessMaint->id);
});
