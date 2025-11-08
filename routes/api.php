<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    // Public auth routes
    Route::prefix('auth')->group(function () {
        // Routes will be registered by Auth module
    });

    // Protected routes (require Sanctum auth)
    Route::middleware(['auth:sanctum'])->group(function () {
        // Module routes will be registered here
    });
});

