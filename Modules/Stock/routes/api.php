<?php

use Illuminate\Support\Facades\Route;
use Modules\Stock\Http\Controllers\StockController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::get('stock', [StockController::class, 'index']);
    Route::get('stock/low-stock-alerts', [StockController::class, 'lowStockAlerts']);
    Route::get('stock/product/{productId}', [StockController::class, 'productStock']);
    Route::get('stock/{id}', [StockController::class, 'show']);
});
