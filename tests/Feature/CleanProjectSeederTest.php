<?php

use Database\Seeders\CleanProjectSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

test('clean project seeder is the first seeder called in database seeder', function () {
    $reflection = new ReflectionClass(DatabaseSeeder::class);
    $method = $reflection->getMethod('run');

    $contents = File::get($reflection->getFileName());

    expect($contents)->toContain('CleanProjectSeeder::class,');

    // Ensure CleanProjectSeeder appears before any other seeder call
    $cleanPos = strpos($contents, 'CleanProjectSeeder::class');
    $deptPos = strpos($contents, 'DepartmentSeeder::class');

    expect($cleanPos)->toBeLessThan($deptPos);
});

test('clean project seeder clears spatie media files, logs, and temporary directories while preserving gitignore', function () {
    // 1. Create a dummy media folder and file in public storage disk
    $mediaDisk = config('media-library.disk_name', 'public');
    Storage::disk($mediaDisk)->put('test_media_dir/sample.txt', 'test media content');

    // 2. Create a dummy spatie temp conversions file
    $spatieTempPath = storage_path('media-library/temp/sample_temp.txt');
    File::ensureDirectoryExists(dirname($spatieTempPath));
    File::put($spatieTempPath, 'temp conversion content');

    // 3. Create a dummy log file
    $dummyLogPath = storage_path('logs/test_cleanup.log');
    File::put($dummyLogPath, 'sample log message to be cleared');

    // Ensure test files were actually created
    expect(Storage::disk($mediaDisk)->exists('test_media_dir/sample.txt'))->toBeTrue();
    expect(File::exists($spatieTempPath))->toBeTrue();
    expect(File::exists($dummyLogPath))->toBeTrue();

    // Run the seeder
    $this->seed(CleanProjectSeeder::class);

    // Verify media files and temporary conversions were removed
    expect(Storage::disk($mediaDisk)->exists('test_media_dir/sample.txt'))->toBeFalse();
    expect(File::exists($spatieTempPath))->toBeFalse();

    // Verify dummy log file was deleted or cleared
    $logClearedOrDeleted = ! File::exists($dummyLogPath) || File::get($dummyLogPath) === '';
    expect($logClearedOrDeleted)->toBeTrue();

    // Verify .gitignore in public storage and logs are preserved
    expect(File::exists(storage_path('app/public/.gitignore')))->toBeTrue();
    expect(File::exists(storage_path('logs/.gitignore')))->toBeTrue();
});
