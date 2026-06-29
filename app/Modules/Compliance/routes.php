<?php

use App\Modules\Compliance\Http\Controllers\FflDealerController;
use Illuminate\Support\Facades\Route;

/*
 * Compliance bundle routes (Compliance team). Admin-only, server-rendered Blade pages
 * (jQuery DataTables) — intentionally NOT Inertia, to mirror a legacy slice of the app.
 */
Route::middleware(['auth', 'can:access-compliance'])
    ->prefix('compliance')
    ->name('compliance.')
    ->group(function () {
        Route::get('ffl-dealers', [FflDealerController::class, 'index'])->name('ffl-dealers.index');
        Route::get('ffl-dealers/data', [FflDealerController::class, 'data'])->name('ffl-dealers.data');
        Route::get('ffl-dealers/create', [FflDealerController::class, 'create'])->name('ffl-dealers.create');
        Route::post('ffl-dealers', [FflDealerController::class, 'store'])->name('ffl-dealers.store');
        Route::get('ffl-dealers/{fflDealer}/edit', [FflDealerController::class, 'edit'])->name('ffl-dealers.edit');
        Route::put('ffl-dealers/{fflDealer}', [FflDealerController::class, 'update'])->name('ffl-dealers.update');
    });
