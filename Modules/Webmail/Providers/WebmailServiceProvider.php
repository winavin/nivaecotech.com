<?php

namespace Modules\Webmail\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class WebmailServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        if (is_dir($viewPath = __DIR__.'/../Resources/views')) {
            $this->loadViewsFrom($viewPath, 'webmail');
        }

        $this->registerRoutes();
    }

    public function register(): void
    {
        //
    }

    protected function registerRoutes(): void
    {
        Route::middleware(['web', 'auth', 'verified', 'user.type:employee,admin,super_admin'])
            ->group(__DIR__.'/../Routes/web.php');
    }
}
