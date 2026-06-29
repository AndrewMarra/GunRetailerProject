<?php

namespace App\Modules\Compliance;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ComplianceServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/resources/views', 'compliance');

        // Gate-based authorization — a deliberate contrast to the model policies used by
        // the Catalog and Accounts bundles.
        Gate::define('access-compliance', fn (User $user) => (bool) $user->is_admin);

        Route::middleware('web')->group(__DIR__.'/routes.php');
    }
}
