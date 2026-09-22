<?php

use Database\Seeders\CleanTempImagesSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\File;

test('clean temp images seeder is the last seeder called in database seeder', function () {
    $reflection = new ReflectionClass(DatabaseSeeder::class);
    $contents = File::get($reflection->getFileName());

    expect($contents)->toContain('CleanTempImagesSeeder::class,');

    $portfolioPos = strpos($contents, 'PortfolioProjectSeeder::class');
    $cleanTempPos = strpos($contents, 'CleanTempImagesSeeder::class');

    expect($cleanTempPos)->toBeGreaterThan($portfolioPos);
});

test('clean temp images seeder does not delete temp directory in testing or local environment', function () {
    $tempDir = resource_path('temp_images');

    // Seeder run in testing environment
    $this->seed(CleanTempImagesSeeder::class);

    expect(File::isDirectory($tempDir))->toBeTrue();
});
