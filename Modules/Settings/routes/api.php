<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    Route::get('settings', [SettingsController::class, 'index']);
    Route::put('settings/company', [SettingsController::class, 'updateCompany']);
    Route::get('settings/currencies', [SettingsController::class, 'currencies']);
    Route::post('settings/currencies', [SettingsController::class, 'createCurrency']);
    Route::put('settings/currencies/{id}', [SettingsController::class, 'updateCurrency']);
    Route::get('settings/tax-rates', [SettingsController::class, 'taxRates']);
    Route::post('settings/tax-rates', [SettingsController::class, 'createTaxRate']);
    Route::put('settings/tax-rates/{id}', [SettingsController::class, 'updateTaxRate']);
    Route::put('settings/branding', [SettingsController::class, 'updateBranding']);
});
