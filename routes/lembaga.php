<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lembaga\SiswaController;

// This file is kept for potential future custom lembaga routes
// Main lembaga routes are defined in madrasah.php

// Add any additional custom routes here that don't conflict with madrasah.php
// For example, API routes, special features, etc.

// Public template download route (tidak perlu login)
Route::get('/public/template-siswa/{lembaga}', function($lembagaId) {
    try {
        $lembaga = App\Models\Lembaga::findOrFail($lembagaId);
        $controller = new SiswaController();
        return $controller->export($lembaga, request());
    } catch (Exception $e) {
        abort(404, 'Template tidak ditemukan');
    }
})->name('public.template.siswa');

// Temporary test route without middleware for debugging
Route::get('/test-export/{lembaga}', function($lembagaId) {
    $lembaga = App\Models\Lembaga::findOrFail($lembagaId);
    $controller = new SiswaController();
    return $controller->export($lembaga, request());
})->name('test.export');
