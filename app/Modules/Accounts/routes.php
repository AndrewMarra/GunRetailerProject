<?php

use App\Modules\Accounts\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

/*
 * Accounts bundle routes (Identity team). Auth-only customer profile & verification.
 */
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'edit'])->name('edit');
    Route::patch('/', [AccountController::class, 'update'])->name('update');
    Route::get('/documents/{field}', [AccountController::class, 'document'])->name('document');
});
