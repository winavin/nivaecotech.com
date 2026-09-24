<?php

use App\Models\Project;
use Database\Seeders\PortfolioProjectSeeder;

test('projects with dedicated folders in temp_images/projects have original images attached', function () {
    $menon = Project::where('name', 'MENON PISTONS')->where('system_type', 'solar_park')->first();

    if (! $menon || $menon->getMedia('images')->isEmpty()) {
        $this->seed(PortfolioProjectSeeder::class);
        $menon = Project::where('name', 'MENON PISTONS')->where('system_type', 'solar_park')->first();
    }
    expect($menon)->not->toBeNull();
    expect($menon->getMedia('images')->count())->toBe(6);

    $mpr = Project::where('name', 'MENON PISTONS & RINGS')->where('system_type', 'solar_park')->first();
    expect($mpr)->not->toBeNull();
    expect($mpr->getMedia('images')->count())->toBe(8);

    $pcl = Project::where('name', 'PRECISION CAMSHAFT')->where('system_type', 'solar_park')->first();
    expect($pcl)->not->toBeNull();
    expect($pcl->getMedia('images')->count())->toBe(12);

    $sapre = Project::where('name', 'SAPRE AUTO ANCILARY')->where('system_type', 'rooftop')->first();
    expect($sapre)->not->toBeNull();
    expect($sapre->getMedia('images')->count())->toBe(4);
});

test('temp_images is organized in resources folder with subdirectories', function () {
    $tempDir = resource_path('temp_images');
    expect(File::isDirectory($tempDir))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/projects'))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/projects/fallbacks'))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/client-logos'))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/blogs'))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/home'))->toBeTrue();
});

test('welcome page asset exists in storage public assets', function () {
    $assetPath = storage_path('app/public/assets/about-solar-farm.jpg');
    expect(File::exists($assetPath))->toBeTrue();
});
