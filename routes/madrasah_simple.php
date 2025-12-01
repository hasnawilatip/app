<?php

use Illuminate\Support\Facades\Route;

// Import controllers yang sudah dibuat
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\YayasanController;
use App\Http\Controllers\Admin\LembagaController as AdminLembagaController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\LaporanKonsolidasiController;

use App\Http\Controllers\Lembaga\DashboardController as LembagaDashboardController;
use App\Http\Controllers\Lembaga\TahunAjaranController;
use App\Http\Controllers\Lembaga\SemesterController;
use App\Http\Controllers\Lembaga\KelasController;
use App\Http\Controllers\Lembaga\MataPelajaranController;
use App\Http\Controllers\Lembaga\GuruController;
use App\Http\Controllers\Lembaga\SiswaController;
use App\Http\Controllers\Lembaga\WaliMuridController;

use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\WaliMurid\DashboardController as WaliDashboardController;

/*
|--------------------------------------------------------------------------
| Madrasah Management Routes
|--------------------------------------------------------------------------
*/

// Super Admin Routes (Operator Yayasan)
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');
    
    // API Routes for Dashboard
    Route::get('/api/lembaga-overview', [AdminDashboardController::class, 'getLembagaOverview'])->name('api.lembaga.overview');
    Route::get('/api/user-stats', [AdminDashboardController::class, 'getUserStats'])->name('api.user.stats');
    
    // Yayasan Management
    Route::resource('yayasan', YayasanController::class);
    
    // Lembaga Management
    Route::resource('lembaga', AdminLembagaController::class);
    Route::post('lembaga/{lembaga}/toggle-status', [AdminLembagaController::class, 'toggleStatus'])->name('lembaga.toggle.status');
    
    // User Management
    // User routes moved to madrasah.php
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('konsolidasi', [LaporanKonsolidasiController::class, 'index'])->name('konsolidasi');
        Route::get('keuangan', [LaporanKonsolidasiController::class, 'keuangan'])->name('keuangan');
        Route::get('akademik', [LaporanKonsolidasiController::class, 'akademik'])->name('akademik');
    });
    
    // Settings
    Route::get('settings', [AdminSettingsController::class, 'index'])->name('settings');
    Route::post('settings', [AdminSettingsController::class, 'update'])->name('settings.update');
});

// Lembaga Admin Routes (MI, MTs, MA)
Route::prefix('lembaga/{lembaga}')->middleware(['auth', 'admin.lembaga', 'check.lembaga'])->name('lembaga.')->group(function () {
    
    // Dashboard
    Route::get('/', [LembagaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [LembagaDashboardController::class, 'index'])->name('dashboard.index');
    
    // API Routes for Dashboard
    Route::get('/api/academic-overview', [LembagaDashboardController::class, 'getAcademicOverview'])->name('api.academic.overview');
    Route::get('/api/financial-summary', [LembagaDashboardController::class, 'getFinancialSummary'])->name('api.financial.summary');
    
    // Academic Management
    Route::prefix('academic')->name('academic.')->group(function () {
        // Tahun Ajaran & Semester
        Route::resource('tahun-ajaran', TahunAjaranController::class);
        Route::resource('semester', SemesterController::class);
        
        // Kelas & Mata Pelajaran
        Route::resource('kelas', KelasController::class);
        Route::resource('mata-pelajaran', MataPelajaranController::class);
    });
    
    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::resource('guru', GuruController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('wali-murid', WaliMuridController::class);
        
        // Bulk operations
        Route::post('siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
        Route::get('siswa/export', [SiswaController::class, 'export'])->name('siswa.export');
        Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
    });
});

// Guru Routes
Route::prefix('guru')->middleware(['auth', 'guru'])->name('guru.')->group(function () {
    
    // Dashboard
    Route::get('/', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard.index');
});

// Wali Murid Routes
Route::prefix('wali')->middleware(['auth', 'wali.murid'])->name('wali.')->group(function () {
    
    // Dashboard
    Route::get('/', [WaliDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [WaliDashboardController::class, 'index'])->name('dashboard.index');
});

// Public Routes
Route::prefix('public')->name('public.')->group(function () {
    Route::get('info', function() {
        return view('public.info');
    })->name('info');
});
