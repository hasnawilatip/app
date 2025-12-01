<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/dashboard/widgets', [DashboardController::class, 'widgets']);
    Route::get('/dashboard/analytics', [DashboardController::class, 'analyticsSummary']);
});
