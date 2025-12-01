<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\YayasanController;
use App\Http\Controllers\WorkflowController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Yayasan API Routes
Route::prefix('yayasan')->group(function() {
    Route::get('/', [YayasanController::class, 'get']);
    Route::post('/', [YayasanController::class, 'createOrUpdate']);
});

// Workflow Automation API Routes
Route::middleware('auth:sanctum')->prefix('workflows')->group(function() {
    Route::get('/', [WorkflowController::class, 'index']);
    Route::post('/', [WorkflowController::class, 'store']);
    Route::get('/{id}', [WorkflowController::class, 'show']);
    Route::put('/{id}', [WorkflowController::class, 'update']);
    Route::delete('/{id}', [WorkflowController::class, 'destroy']);
    
    // Workflow Actions
    Route::post('/{id}/execute', [WorkflowController::class, 'execute']);
    Route::post('/{id}/toggle', [WorkflowController::class, 'toggle']);
    Route::get('/{id}/history', [WorkflowController::class, 'history']);
    Route::post('/{id}/test', [WorkflowController::class, 'test']);
});

// Absensi API Routes
Route::get('/siswa-list', function() {
    $siswa = App\Models\Siswa::select('id', 'nama', 'nis')->get();
    return response()->json($siswa);
});
