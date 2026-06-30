<?php

use App\Modules\Accounts\AccountsServiceProvider;
use App\Modules\Catalog\CatalogServiceProvider;
use App\Modules\Compliance\ComplianceServiceProvider;
use App\Modules\Orders\OrdersServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,

    // Bundles / team-owned modules.
    CatalogServiceProvider::class,
    AccountsServiceProvider::class,
    ComplianceServiceProvider::class,
    OrdersServiceProvider::class,
];
