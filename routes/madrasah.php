<?php

use Illuminate\Support\Facades\Route;

// Import controllers yang sudah dibuat
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\BerandaAdminController;
use App\Http\Controllers\Admin\YayasanController;
use App\Http\Controllers\Admin\LembagaController as AdminLembagaController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\LaporanKonsolidasiController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;

use App\Http\Controllers\Lembaga\DashboardController as LembagaDashboardController;
use App\Http\Controllers\Lembaga\TahunAjaranController;
use App\Http\Controllers\Lembaga\SemesterController;
use App\Http\Controllers\Lembaga\KelasController;
use App\Http\Controllers\Lembaga\MataPelajaranController;
use App\Http\Controllers\Lembaga\JadwalPelajaranController;
use App\Http\Controllers\Lembaga\NaikKelasController;
use App\Http\Controllers\Lembaga\GuruController;
use App\Http\Controllers\Lembaga\SiswaController;
use App\Http\Controllers\Lembaga\QrAttendanceController;
use App\Http\Controllers\Lembaga\BukuIndukController;
use App\Http\Controllers\Lembaga\WaliMuridController;
use App\Http\Controllers\Lembaga\UserController;
use App\Http\Controllers\Lembaga\MutasiMasukController;
use App\Http\Controllers\Lembaga\MutasiKeluarController;
use App\Http\Controllers\Lembaga\NilaiController;
use App\Http\Controllers\Lembaga\RaporController;
use App\Http\Controllers\Lembaga\JenisBiayaController;
use App\Http\Controllers\Lembaga\SppController;
use App\Http\Controllers\Lembaga\TagihanController;
use App\Http\Controllers\Lembaga\PembayaranController;
use App\Http\Controllers\Lembaga\ProfileController;
use App\Http\Controllers\Lembaga\SettingsController as LembagaSettingsController;
use App\Http\Controllers\Lembaga\LaporanController;
use App\Http\Controllers\Lembaga\KeuanganController;

use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\WaliMurid\DashboardController as WaliDashboardController;

/*
|--------------------------------------------------------------------------
| Madrasah Management Routes
|--------------------------------------------------------------------------
*/

// Super Admin Routes (Operator Yayasan)
Route::prefix('admin')->middleware(['auth', 'auth.admin'])->name('admin.')->group(function () {
    
    // Dashboard - Multiple route aliases for consistency
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/beranda', [BerandaAdminController::class, 'index'])->name('beranda');
    Route::get('/home', [AdminDashboardController::class, 'index'])->name('home');
    
    // API Routes for Dashboard
    Route::get('/api/lembaga-overview', [AdminDashboardController::class, 'getLembagaOverview'])->name('api.lembaga.overview');
    Route::get('/api/user-stats', [AdminDashboardController::class, 'getUserStats'])->name('api.user.stats');
    
    // Yayasan Management - Tambahkan create dan store untuk multiple yayasan
    Route::resource('yayasan', YayasanController::class)->only(['index', 'create', 'store', 'edit', 'update', 'show', 'destroy']);
    
    // Lembaga Management
    Route::resource('lembaga', AdminLembagaController::class);
    Route::post('lembaga/{lembaga}/toggle-status', [AdminLembagaController::class, 'toggleStatus'])->name('lembaga.toggle.status');
    
    // Gate Attendance SuperAdmin Routes
    Route::prefix('gate-attendance')->name('gate-attendance.')->group(function () {
        Route::get('/overview', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'globalOverview'])->name('overview');
        Route::get('/analytics', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'globalAnalytics'])->name('analytics');
        Route::get('/lembaga-list', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'lembagaList'])->name('lembaga-list');
        Route::post('/generate-report', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'generateGlobalReport'])->name('generate-report');
        Route::get('/settings', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'getSettings'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\Admin\SuperAdminGateAttendanceController::class, 'updateSettings'])->name('settings.update');
    });
    
    // User Management - specific routes first
    Route::post('users/{user}/assign-role', [UserManagementController::class, 'assignRole'])->name('users.assign-role');
    Route::delete('users/{user}/remove-role', [UserManagementController::class, 'removeRole'])->name('users.remove-role');
    Route::patch('users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/bulk-action', [UserManagementController::class, 'bulkAction'])->name('users.bulk-action');
    Route::get('users-export', [UserManagementController::class, 'export'])->name('users.export');
    
    // User Management - type-specific routes
    Route::get('users/superadmin', [UserManagementController::class, 'superadmin'])->name('users.superadmin');
    Route::get('users/admin-lembaga', [UserManagementController::class, 'adminLembaga'])->name('users.admin-lembaga');
    
    // User Management - resource routes
    Route::resource('users', UserManagementController::class);
    
    // Admin Lembaga Management - specific routes first
    Route::patch('admin-users/{user}/toggle-status', [UserAdminController::class, 'toggleStatus'])->name('users.admin.toggle-status');
    
    // Admin Lembaga Management - resource routes  
    Route::resource('admin-users', UserAdminController::class, ['as' => 'users.admin']);
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('konsolidasi', [LaporanKonsolidasiController::class, 'index'])->name('konsolidasi');
        Route::get('keuangan', [LaporanKonsolidasiController::class, 'keuangan'])->name('keuangan');
        Route::get('akademik', [LaporanKonsolidasiController::class, 'akademik'])->name('akademik');
    });
    
    // Berita Management
    Route::resource('berita', AdminBeritaController::class)->parameters([
        'berita' => 'berita'
    ]);
    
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
        
        // Jadwal & Academic Operations
        Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
        Route::resource('naik-kelas', NaikKelasController::class);
    });

    // QR Attendance System
    Route::prefix('qr-attendance')->name('qr-attendance.')->group(function () {
        // Dashboard and Overview
        Route::get('/', [QrAttendanceController::class, 'index'])->name('index');
        
        // Session Management
        Route::get('create', [QrAttendanceController::class, 'createSession'])->name('create');
        Route::post('/', [QrAttendanceController::class, 'storeSession'])->name('store');
        Route::get('{session}', [QrAttendanceController::class, 'showSession'])->name('show');
        Route::get('{session}/qr-display', [QrAttendanceController::class, 'qrDisplay'])->name('qr-display');
        Route::post('{session}/close', [QrAttendanceController::class, 'closeSession'])->name('close');
        Route::get('{session}/export', [QrAttendanceController::class, 'exportSession'])->name('export');
        Route::get('{session}/attendance-data', [QrAttendanceController::class, 'getAttendanceData'])->name('attendance-data');
        Route::post('{session}/send-reminder', [QrAttendanceController::class, 'sendReminder'])->name('send-reminder');
        
        // Records and Reports
        Route::get('records', [QrAttendanceController::class, 'records'])->name('records');
        Route::get('reports', [QrAttendanceController::class, 'reports'])->name('reports');
        Route::get('reports/export', [QrAttendanceController::class, 'exportReport'])->name('export-report');
    });

    // Gate Attendance System 
    Route::prefix('gate-attendance')->name('gate-attendance.')->group(function () {
        // Dashboard and Management
        Route::get('/', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'manageSessions'])->name('index');
        Route::get('/demo', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'demo'])->name('demo');
        Route::get('/dashboard', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'dashboard'])->name('dashboard');
        
        // Session Management
        Route::post('/create-daily-session', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'createDailySession'])->name('create-daily-session');
        Route::post('/create-session', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'createSession'])->name('create-session');
        Route::get('/manage-sessions', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'manageSessions'])->name('manage-sessions');
        Route::put('/sessions/{session}', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'updateSession'])->name('update-session');
        Route::delete('/sessions/{session}', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'deleteSession'])->name('delete-session');
        
        // QR Code Management
        Route::get('/users/{type}', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'getUsersByType'])->name('users-by-type');
        Route::post('/generate-personal-qr', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'generatePersonalQR'])->name('generate-personal-qr');
        Route::get('/bulk-qr', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'bulkQRGeneration'])->name('bulk-qr');
        
        // QR Code Generation Routes
        Route::prefix('qr-codes')->name('qr-codes.')->group(function () {
            Route::get('/download', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'downloadSingleQR'])->name('download');
            Route::get('/bulk-download', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'downloadBulkQR'])->name('bulk-download');
            Route::get('/preview', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'previewQRCodes'])->name('preview');
            Route::post('/preview', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'previewQRCodes']);
            Route::post('/generate', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'generateQRCode'])->name('generate');
            Route::post('/generate-bulk', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'generateBulkQRCodes'])->name('generate-bulk');
        });
        
        // Gate Scanning
        Route::post('/scan', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'processScan'])->name('scan');
        Route::get('/logs', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'attendanceLogs'])->name('logs');
        Route::get('/stats', [\App\Http\Controllers\Lembaga\GateAttendanceController::class, 'attendanceStats'])->name('stats');
    });
    
    // User Management
    Route::prefix('users')->name('users.')->group(function () {
    // Manual route for siswa.create to ensure compatibility
    Route::get('siswa/create', [SiswaController::class, 'create'])->name('lembaga.users.siswa.create');
        // Guru specific routes (must be before resource route)
        Route::get('guru/template', [GuruController::class, 'downloadTemplate'])->name('guru.template');
        Route::get('guru/import-form', [GuruController::class, 'importForm'])->name('guru.import-form');
        Route::post('guru/import', [GuruController::class, 'import'])->name('guru.import');
        
        // Wali Murid specific routes (must be before resource route)
        Route::get('wali-murid/template', [WaliMuridController::class, 'downloadTemplate'])->name('wali-murid.template');
        Route::get('wali-murid/import-form', [WaliMuridController::class, 'importForm'])->name('wali-murid.import-form');
        Route::post('wali-murid/import', [WaliMuridController::class, 'import'])->name('wali-murid.import');
        
        // Buku Induk specific routes (must be before resource route)
        Route::get('buku-induk/template', [BukuIndukController::class, 'downloadTemplate'])->name('buku-induk.template');
        Route::post('buku-induk/import', [BukuIndukController::class, 'import'])->name('buku-induk.import');
        Route::post('buku-induk/sync', [BukuIndukController::class, 'syncBukuInduk'])->name('buku-induk.sync');
        Route::get('buku-induk/ppdb-data', [BukuIndukController::class, 'getPpdbData'])->name('buku-induk.ppdb-data');
        Route::post('buku-induk/import-ppdb', [BukuIndukController::class, 'importPpdb'])->name('buku-induk.import-ppdb');
        Route::post('buku-induk/{bukuInduk}/update-status', [BukuIndukController::class, 'updateStatus'])->name('buku-induk.update-status');
        Route::post('buku-induk/{bukuInduk}/generate-nis', [BukuIndukController::class, 'generateNIS'])->name('buku-induk.generate-nis');
        Route::get('buku-induk/{bukuInduk}/print', [BukuIndukController::class, 'print'])->name('buku-induk.print');
        Route::get('buku-induk/print-all', [BukuIndukController::class, 'printAll'])->name('buku-induk.print-all');
        
        // Resource routes
    Route::resource('guru', GuruController::class);
        Route::resource('buku-induk', BukuIndukController::class);
        Route::resource('wali-murid', WaliMuridController::class);
    });

    // Student Records
    Route::prefix('records')->name('records.')->group(function () {
        Route::resource('buku-induk', BukuIndukController::class);
        Route::resource('mutasi-masuk', MutasiMasukController::class);
        Route::post('mutasi-masuk/{mutasiMasuk}/verify', [MutasiMasukController::class, 'verify'])->name('mutasi-masuk.verify');
        Route::resource('mutasi-keluar', MutasiKeluarController::class);
        Route::patch('mutasi-keluar/{mutasiKeluar}/approve', [MutasiKeluarController::class, 'approve'])->name('mutasi-keluar.approve');
        Route::patch('mutasi-keluar/{mutasiKeluar}/reject', [MutasiKeluarController::class, 'reject'])->name('mutasi-keluar.reject');
        Route::resource('nilai', NilaiController::class);
        Route::resource('rapor', RaporController::class);
    });

    // Users Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::resource('guru', GuruController::class);
        Route::resource('wali-murid', WaliMuridController::class);
        Route::resource('buku-induk', BukuIndukController::class);
        
        // User Management (Create user accounts for wali and siswa)
        Route::resource('manage', UserController::class);
    });
    
    // Siswa Management (with custom route names)
    Route::prefix('users')->group(function () {
        Route::resource('siswa', SiswaController::class, ["names" => [
            "create" => "users.siswa.create",
            "index" => "users.siswa.index",
            "store" => "users.siswa.store",
            "show" => "users.siswa.show",
            "edit" => "users.siswa.edit",
            "update" => "users.siswa.update",
            "destroy" => "users.siswa.destroy"
        ]]);
        
        // Bulk operations for siswa
        Route::post('siswa/import', [SiswaController::class, 'import'])->name('users.siswa.import');
        Route::get('siswa/export', [SiswaController::class, 'export'])->name('users.siswa.export');
    });

    // Financial Management
    Route::prefix('financial')->name('financial.')->group(function () {
        Route::resource('jenis-biaya', JenisBiayaController::class);
        Route::resource('spp', SppController::class);
        Route::resource('tagihan', TagihanController::class);
        Route::resource('pembayaran', PembayaranController::class);
        
        // Kwitansi route
        Route::get('pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])
            ->name('pembayaran.kwitansi');
        
        // Update payment status route
        Route::patch('pembayaran/{pembayaran}/update-status', [PembayaranController::class, 'updateStatus'])
            ->name('pembayaran.update-status');
    });
    
    // Profile and Settings
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('settings', [LembagaSettingsController::class, 'index'])->name('settings.index');
    Route::put('settings/password', [LembagaSettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::put('settings/notifications', [LembagaSettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::put('settings/general', [LembagaSettingsController::class, 'updateGeneral'])->name('settings.general.update');
    
    // Reports
    Route::get('reports', [LaporanController::class, 'index'])->name('reports.index');
    Route::get('reports/akademik', [LaporanController::class, 'akademik'])->name('reports.akademik');
    Route::get('reports/keuangan', [LaporanController::class, 'keuangan'])->name('reports.keuangan');
    Route::get('reports/siswa', [LaporanController::class, 'siswa'])->name('reports.siswa');
    Route::get('reports/kehadiran', [LaporanController::class, 'kehadiran'])->name('reports.kehadiran');
    
    // Keuangan Overview
    Route::get('keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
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
        return response()->json([
            'message' => 'Madrasah Management System API',
            'version' => '1.0.0',
            'status' => 'active'
        ]);
    })->name('info');
});
