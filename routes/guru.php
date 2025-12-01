<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\SimpleGuruController;
use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\GuruNilaiController;
use App\Http\Controllers\Guru\GuruAbsensiController;
use App\Http\Controllers\Guru\GuruJadwalController;
use App\Http\Controllers\Guru\GuruKomunikasiController;

/*
|--------------------------------------------------------------------------
| Guru Routes
|--------------------------------------------------------------------------
|
| Here is where you can register guru routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| contains the "guru" middleware group.
|
*/

// Test route without middleware
Route::get('/guru/test', function() {
    return 'Guru test route works!';
});

// Test simple dashboard dengan HTML langsung
Route::get('/guru/test-simple', function() {
    return '<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">
                <i class="bx bx-chalkboard me-2"></i>Dashboard Guru
            </span>
            <span class="text-white">guru@demo.com</span>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success">
                    <h4><i class="bx bx-user-circle me-2"></i>Selamat Datang, Guru Demo!</h4>
                    <p>Dashboard Guru berhasil dimuat dengan template Bootstrap standalone.</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-chalkboard display-4 text-primary"></i>
                        <h3>3</h3>
                        <p>Total Kelas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-user display-4 text-success"></i>
                        <h3>45</h3>
                        <p>Total Siswa</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-book display-4 text-info"></i>
                        <h3>2</h3>
                        <p>Mata Pelajaran</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bx bx-user-check display-4 text-warning"></i>
                        <h3>8</h3>
                        <p>Absensi Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h5>Kelas Mengajar</h5></div>
                    <div class="card-body">
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between">
                                <span>VII A - Matematika</span>
                                <span class="badge bg-primary">25 siswa</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between">
                                <span>VIII B - IPA</span>
                                <span class="badge bg-primary">20 siswa</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h5>Aksi Cepat</h5></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 mb-2">
                                <button class="btn btn-outline-primary w-100">
                                    <i class="bx bx-star"></i> Input Nilai
                                </button>
                            </div>
                            <div class="col-6 mb-2">
                                <button class="btn btn-outline-success w-100">
                                    <i class="bx bx-user-check"></i> Absensi
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-info w-100">
                                    <i class="bx bx-calendar"></i> Jadwal
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-warning w-100">
                                    <i class="bx bx-message"></i> Komunikasi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>';
});

// Test Sneat dashboard
Route::get('/guru/test-sneat', function() {
    $data = [
        'user' => (object)['name' => 'Guru Demo', 'email' => 'guru@demo.com'],
        'statistics' => [
            'total_kelas' => 3,
            'total_siswa' => 45,
            'mata_pelajaran' => 2,
            'absensi_hari_ini' => 8,
        ],
        'kelas_mengajar' => [
            ['nama' => 'VII A', 'mata_pelajaran' => 'Matematika', 'jumlah_siswa' => 25],
            ['nama' => 'VIII B', 'mata_pelajaran' => 'IPA', 'jumlah_siswa' => 20],
        ],
        'jadwal_hari_ini' => [
            ['jam' => '07:30 - 09:00', 'kelas' => 'VII A', 'mata_pelajaran' => 'Matematika'],
            ['jam' => '09:15 - 10:45', 'kelas' => 'VIII B', 'mata_pelajaran' => 'IPA'],
        ],
        'recent_activities' => [
            ['activity' => 'Input nilai UTS Matematika Kelas VII A', 'time' => '2 jam yang lalu'],
            ['activity' => 'Absensi siswa Kelas VIII B', 'time' => '1 hari yang lalu'],
        ]
    ];
    
    return view('guru.dashboard-sneat', $data);
});

Route::middleware(['auth', 'guru'])->prefix('guru')->name('guru.')->group(function () {
    
    // Root guru route - redirect to dashboard
    Route::get('/', function () {
        return redirect()->route('guru.dashboard');
    });
    
    // Dashboard - using simple controller for now
    Route::get('/dashboard', [SimpleGuruController::class, 'dashboard'])->name('dashboard');
    
    // Advanced dashboard (commented out until issues are resolved)
    // Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/clear-cache', [GuruDashboardController::class, 'clearCache'])->name('dashboard.clear-cache');

    // Nilai Management
    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [GuruNilaiController::class, 'index'])->name('index');
        Route::post('/store', [GuruNilaiController::class, 'store'])->name('store');
        Route::get('/data', [GuruNilaiController::class, 'getNilaiDataAjax'])->name('data');
        Route::post('/import', [GuruNilaiController::class, 'import'])->name('import');
        Route::get('/export', [GuruNilaiController::class, 'export'])->name('export');
        Route::delete('/{id}', [GuruNilaiController::class, 'destroy'])->name('destroy');
    });

    // Absensi Management
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [GuruAbsensiController::class, 'index'])->name('index');
        Route::post('/store', [GuruAbsensiController::class, 'store'])->name('store');
        Route::get('/data', [GuruAbsensiController::class, 'getAbsensiData'])->name('data');
        Route::get('/report', [GuruAbsensiController::class, 'report'])->name('report');
        Route::get('/export', [GuruAbsensiController::class, 'export'])->name('export');
    });

    // Jadwal Management
    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [GuruJadwalController::class, 'index'])->name('index');
        Route::get('/{id}', [GuruJadwalController::class, 'show'])->name('show');
        Route::put('/{id}/status', [GuruJadwalController::class, 'updateStatus'])->name('update-status');
        Route::put('/{id}/complete', [GuruJadwalController::class, 'markCompleted'])->name('mark-completed');
        Route::get('/minggu/data', [GuruJadwalController::class, 'getJadwalMinggu'])->name('minggu.data');
    });

    // Komunikasi Management
    Route::prefix('komunikasi')->name('komunikasi.')->group(function () {
        Route::get('/', [GuruKomunikasiController::class, 'index'])->name('index');
        Route::get('/create', [GuruKomunikasiController::class, 'create'])->name('create');
        Route::post('/store', [GuruKomunikasiController::class, 'store'])->name('store');
        Route::get('/{id}', [GuruKomunikasiController::class, 'show'])->name('show');
        Route::post('/{id}/reply', [GuruKomunikasiController::class, 'reply'])->name('reply');
        Route::get('/siswa/data', [GuruKomunikasiController::class, 'getSiswaForKomunikasi'])->name('siswa.data');
        Route::put('/{id}/mark-read', [GuruKomunikasiController::class, 'markAsRead'])->name('mark-read');
    });
});
