<?php

namespace Database\Seeders;

use FilesystemIterator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

class CleanProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command?->info('Running CleanProjectSeeder: Preparing fresh production-ready state...');

        $this->clearMediaLibrary();
        $this->clearLogs();
        $this->clearTemporaryAndCacheFiles();
        $this->ensureStorageLink();

        $this->command?->info('CleanProjectSeeder completed successfully.');
    }

    /**
     * Clear all files, directories, and database records created by Spatie Media Library.
     */
    protected function clearMediaLibrary(): void
    {
        // 1. Clear media disk (defaults to 'public')
        $mediaDiskName = (string) config('media-library.disk_name', 'public');
        $this->cleanStorageDisk($mediaDiskName);

        // 2. Clear conversions disk if distinct
        $conversionsDiskName = config('media-library.conversions_disk_name');
        if ($conversionsDiskName && $conversionsDiskName !== $mediaDiskName) {
            $this->cleanStorageDisk((string) $conversionsDiskName);
        }

        // 3. Clear local storage/app/public directory explicitly (preserving assets)
        $publicStoragePath = storage_path('app/public');
        if (File::isDirectory($publicStoragePath)) {
            $this->cleanDirectoryPreservingGitignore($publicStoragePath, ['assets']);
        }

        // 4. Clear Spatie temporary conversions directory: storage/media-library
        $spatieTempPath = storage_path('media-library');
        if (File::isDirectory($spatieTempPath)) {
            $this->cleanDirectoryPreservingGitignore($spatieTempPath);
        }

        // 5. Truncate media table in database if it exists
        if (Schema::hasTable('media')) {
            DB::table('media')->truncate();
        }

        $this->command?->info('  [✓] Cleared Spatie Media Library files, temp conversions, and database records.');
    }

    /**
     * Clean all directories and files on a given Storage disk, preserving .gitignore and assets.
     */
    protected function cleanStorageDisk(string $diskName): void
    {
        try {
            $disk = Storage::disk($diskName);

            foreach ($disk->directories() as $directory) {
                if ($directory === 'assets' || str_starts_with($directory, 'assets/')) {
                    continue;
                }
                $disk->deleteDirectory($directory);
            }

            foreach ($disk->files() as $file) {
                if (basename($file) !== '.gitignore') {
                    $disk->delete($file);
                }
            }
        } catch (Throwable $e) {
            $this->command?->warn("  [!] Notice cleaning storage disk [{$diskName}]: {$e->getMessage()}");
        }
    }

    /**
     * Clear all log files in storage/logs while preserving .gitignore.
     */
    protected function clearLogs(): void
    {
        $logsDir = storage_path('logs');

        if (File::isDirectory($logsDir)) {
            foreach (File::files($logsDir) as $file) {
                if ($file->getFilename() === '.gitignore') {
                    continue;
                }

                try {
                    File::delete($file->getPathname());
                } catch (Throwable) {
                    // Truncate file if currently held open by another process
                    @file_put_contents($file->getPathname(), '');
                }
            }
        }

        $this->command?->info('  [✓] Cleared application log files.');
    }

    /**
     * Clear framework temporary files, view cache, app cache, sessions, and routes.
     */
    protected function clearTemporaryAndCacheFiles(): void
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('clear-compiled');
        } catch (Throwable) {
            // Early bootstrap / non-critical if some commands fail in specific environments
        }

        $frameworkDirs = [
            storage_path('framework/cache/data'),
            storage_path('framework/views'),
            storage_path('framework/sessions'),
            storage_path('framework/testing'),
        ];

        foreach ($frameworkDirs as $dir) {
            $this->cleanDirectoryPreservingGitignore($dir);
        }

        $this->command?->info('  [✓] Cleared temporary framework files, caches, views, and sessions.');
    }

    /**
     * Ensure the storage:link symlink exists for public media serving.
     */
    protected function ensureStorageLink(): void
    {
        try {
            Artisan::call('storage:link');
        } catch (Throwable) {
            // Already linked or unsupported environment
        }
    }

    /**
     * Recursively delete subdirectories and files inside a directory while keeping .gitignore and preserved folders.
     *
     * @param  array<int, string>  $preservedFolders
     */
    protected function cleanDirectoryPreservingGitignore(string $directory, array $preservedFolders = []): void
    {
        if (! File::isDirectory($directory)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $path = $item->getRealPath();

            // Skip preserved folders
            foreach ($preservedFolders as $preserved) {
                if (str_contains($path, DIRECTORY_SEPARATOR.$preserved.DIRECTORY_SEPARATOR) || str_ends_with($path, DIRECTORY_SEPARATOR.$preserved)) {
                    continue 2;
                }
            }

            if ($item->isDir()) {
                // Remove directory only if empty (so directories with .gitignore are retained)
                @rmdir($path);
            } else {
                if ($item->getFilename() !== '.gitignore') {
                    try {
                        File::delete($path);
                    } catch (Throwable) {
                        @file_put_contents($path, '');
                    }
                }
            }
        }
    }
}
