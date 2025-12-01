<?php

use Illuminate\Support\Facades\Route;

// Test route for QR button - no authentication required
Route::get('/test-qr-button', function() {
    return view('test.qr-button-test');
})->name('test.qr-button');
