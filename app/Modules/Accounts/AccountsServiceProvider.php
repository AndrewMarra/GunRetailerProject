<?php

namespace App\Modules\Accounts;

use App\Modules\Accounts\Models\CustomerProfile;
use App\Modules\Accounts\Policies\CustomerProfilePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');

        Gate::policy(CustomerProfile::class, CustomerProfilePolicy::class);

        Route::middleware('web')->group(__DIR__.'/routes.php');
    }
}
