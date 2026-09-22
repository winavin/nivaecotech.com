<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CleanTempImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $tempDir = resource_path('temp_images');

            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
                $this->command?->info('  [✓] Deleted temporary seed images directory in production.');
            }

            // Cleanup legacy location if present
            $legacyDir = database_path('seeders/temp_images');
            if (File::isDirectory($legacyDir)) {
                File::deleteDirectory($legacyDir);
            }
        }
    }
}
