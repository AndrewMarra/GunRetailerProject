<?php

use App\Modules\Catalog\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
 * Catalog bundle routes. Loaded by CatalogServiceProvider (not routes/web.php),
 * so the Storefront team owns its own URL surface.
 */
Route::prefix('catalog')->name('catalog.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
});
