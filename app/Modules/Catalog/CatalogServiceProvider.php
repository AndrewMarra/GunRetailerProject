<?php

namespace App\Modules\Catalog;

use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Policies\ProductPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Bootstraps the Catalog bundle as a self-contained unit:
 * its own migrations, routes, and policy registration all live here.
 */
class CatalogServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');

        Gate::policy(Product::class, ProductPolicy::class);

        Route::middleware('web')->group(__DIR__.'/routes.php');
    }
}
