<?php

use Illuminate\Support\Facades\Route;
use Modules\Sales\Http\Controllers\SalesController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('sales', SalesController::class);
    Route::post('sales/{id}/refund', [SalesController::class, 'refund']);
    Route::get('sales/{id}/invoice', [SalesController::class, 'invoice']);
    Route::apiResource('customers', \Modules\Sales\Http\Controllers\CustomerController::class);
});
