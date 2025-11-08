<?php

use Illuminate\Support\Facades\Route;
use Modules\Subscription\Http\Controllers\SubscriptionController;

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {
    // Plans
    Route::get('subscription/plans', [SubscriptionController::class, 'plans']);
    
    // Current subscription
    Route::get('subscription/current', [SubscriptionController::class, 'current']);
    
    // Subscription management
    Route::post('subscription/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::post('subscription/cancel', [SubscriptionController::class, 'cancel']);
    Route::post('subscription/resume', [SubscriptionController::class, 'resume']);
    Route::put('subscription/payment-method', [SubscriptionController::class, 'updatePaymentMethod']);
    
    // Invoices
    Route::get('subscription/invoices', [SubscriptionController::class, 'invoices']);
    Route::get('subscription/upcoming-invoice', [SubscriptionController::class, 'upcomingInvoice']);
});
