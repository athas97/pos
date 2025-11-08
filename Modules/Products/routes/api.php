<?php

use Illuminate\Support\Facades\Route;
use Modules\Products\Http\Controllers\ProductsController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('products', ProductsController::class);
});
