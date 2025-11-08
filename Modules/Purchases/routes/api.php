<?php

use Illuminate\Support\Facades\Route;
use Modules\Purchases\Http\Controllers\PurchasesController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('purchases', PurchasesController::class);
    Route::apiResource('suppliers', \Modules\Purchases\Http\Controllers\SupplierController::class);
});
