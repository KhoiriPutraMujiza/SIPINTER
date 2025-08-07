<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router; // Import the Router class

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void // Inject Router here
    {
        // Register the custom middleware with the alias 'role'
        // This is equivalent to registering it in $routeMiddleware in Kernel.php
        $router->aliasMiddleware('role', \App\Http\Middleware\RoleMiddleware::class);
    }
}
