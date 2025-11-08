<?php

use Illuminate\Support\Facades\Route;
use Modules\Reports\Http\Controllers\ReportsController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::get('reports/sales', [ReportsController::class, 'sales']);
    Route::get('reports/purchases', [ReportsController::class, 'purchases']);
    Route::get('reports/profit-loss', [ReportsController::class, 'profitLoss']);
    Route::get('reports/daily-sales', [ReportsController::class, 'dailySales']);
    Route::get('reports/top-products', [ReportsController::class, 'topProducts']);
});
