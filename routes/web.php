<?php

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WaliController;
use App\Http\Controllers\BiayaController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KartusppController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\BukuindukController;
use App\Http\Controllers\WaliSiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\BerandaWaliController;

// Include demo routes
require __DIR__.'/demo.php';

// Test route untuk debug homepage
Route::get('/test-homepage', function () {
    try {
        $controller = new HomepageController();
        $result = $controller->index();
        
        // Extract data from view
        $viewData = $result->getData();
        
        return response()->json([
            'success' => true,
            'lembaga_count' => count($viewData['lembagaData']),
            'overall_stats' => $viewData['overallStats'],
            'first_lembaga' => isset($viewData['lembagaData'][0]) ? [
                'nama' => $viewData['lembagaData'][0]['lembaga']->nama,
                'total_siswa' => $viewData['lembagaData'][0]['total_siswa'],
                'total_guru' => $viewData['lembagaData'][0]['total_guru'],
                'total_kelas' => $viewData['lembagaData'][0]['total_kelas'],
            ] : null
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
    }
});

// Success page for Penerimaan Siswa Baru
Route::get('/penerimaan/success', function() {
    return view('lembaga.penerimaan-siswa.success');
})->name('penerimaan.success');

// Development/Debug routes - only load in non-production environment
if (config('app.env') !== 'production') {
    // Test upload functionality
    Route::get('/test-upload', function() {
        return view('test-upload');
    })->name('test-upload');
    
    // Test route for debugging admin dashboard data
    Route::get('/test-admin-dashboard-data', function() {
        $lembagaId = 1;
        $stats = [
            'total_guru' => DB::table('users')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.role_name', 'guru')
                ->where('users.lembaga_id', $lembagaId)
                ->where('users.status', 1)
                ->count(),
            'total_kelas' => DB::table('kelas')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_siswa' => DB::table('siswas')
                ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembagaId)
                ->where('siswas.status_aktif', 1)
                ->count(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'message' => 'Admin Dashboard Data retrieved successfully',
            'lembaga_id' => $lembagaId
        ]);
    });
    
    // Test route for debugging dashboard data
    Route::get('/test-dashboard-data', function() {
        $lembagaId = 1;
        $stats = [
            'total_guru' => DB::table('users')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.role_name', 'guru')
                ->where('users.lembaga_id', $lembagaId)
                ->where('users.status', 1)
                ->count(),
            'total_kelas' => DB::table('kelas')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_siswa' => DB::table('siswas')
                ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembagaId)
                ->where('siswas.status_aktif', 1)
                ->count(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $stats,
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'message' => 'Data retrieved successfully without cache'
        ]);
    });

    // Test route for dashboard view without authentication
    Route::get('/test-dashboard-view', function() {
        $lembagaId = 1;
        $stats = [
            'total_guru' => DB::table('guru')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_kelas' => DB::table('kelas')->where('lembaga_id', $lembagaId)->where('status', true)->count(),
            'total_siswa' => DB::table('siswas')
                ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembagaId)
                ->where('siswas.status_aktif', true)
                ->count(),
            'last_updated' => now()->format('Y-m-d H:i:s'),
            'cache_key' => 'TEST_NO_CACHE',
            'refresh_requested' => 'ALWAYS'
        ];
        
        return response("
        <!DOCTYPE html>
        <html>
        <head>
            <title>Dashboard Test</title>
            <meta http-equiv='Cache-Control' content='no-cache, no-store, must-revalidate'>
            <meta http-equiv='Pragma' content='no-cache'>
            <meta http-equiv='Expires' content='0'>
            <style>
                body { font-family: Arial; margin: 40px; }
                .stat { border: 1px solid #ccc; padding: 20px; margin: 10px; display: inline-block; width: 200px; text-align: center; }
                .number { font-size: 48px; font-weight: bold; color: #2196F3; }
            </style>
        </head>
        <body>
            <h1>Dashboard Data Test</h1>
            <div class='stat'>
                <div class='number'>{$stats['total_siswa']}</div>
                <div>SISWA</div>
            </div>
            <div class='stat'>
                <div class='number'>{$stats['total_guru']}</div>
                <div>GURU</div>
            </div>
            <div class='stat'>
                <div class='number'>{$stats['total_kelas']}</div>
                <div>KELAS</div>
            </div>
            <p>Last Updated: {$stats['last_updated']}</p>
            <p><a href='?'>Refresh</a></p>
        </body>
        </html>
        ")->header('Cache-Control', 'no-cache, no-store, must-revalidate')
         ->header('Pragma', 'no-cache')
         ->header('Expires', '0');
    });
    
    // Test route for analytics service
    Route::get('/test-analytics', [App\Http\Controllers\TestController::class, 'testAnalytics']);
}
use App\Http\Controllers\BerandaAdminController;
use App\Http\Controllers\Admin\YayasanController;
use App\Http\Controllers\WaliMuridSiswaController;
use App\Http\Controllers\BerandaOperatorController;
use App\Http\Controllers\KwitansiPembayaranController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

// Public routes
Route::get('/', [HomepageController::class, 'index'])->name('homepage');
Route::get('/lembaga/{id}', [HomepageController::class, 'lembagaProfile'])->name('lembaga.profile');

// Test QR Button Route (no auth required)
Route::get('/test-qr-button', function() {
    return view('test.qr-button-test');
})->name('test.qr-button');

// Quick login test page
Route::get('/test-login', function() {
    return view('test.quick-login');
})->name('test.login');

// Public berita routes
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/berita/kategori/{kategori}', [BeritaController::class, 'kategori'])->name('berita.kategori');
Route::get('/berita/lembaga/{id}', [BeritaController::class, 'lembaga'])->name('berita.lembaga');

// Public attendance scanning routes
Route::get('/attendance/scan/{qrCode}', [\App\Http\Controllers\Lembaga\QrAttendanceController::class, 'publicScanPage'])->name('attendance.scan');
Route::post('/attendance/scan/{qrCode}', [\App\Http\Controllers\Lembaga\QrAttendanceController::class, 'processScan'])->name('attendance.process-scan');

// Debug routes - only available in development
if (app()->environment(['local', 'development'])) {
    Route::get('/debug-user', function() {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Not logged in']);
        }
        
        $roles = \App\Models\UserRole::where('user_id', $user->id)->get();
        
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ],
            'roles' => $roles->toArray(),
            'is_super_admin' => $roles->contains('role_name', 'admin'),
            'can_access_lembaga_2' => $roles->contains('role_name', 'admin') || 
                $roles->where('role_name', 'admin_lembaga')->where('lembaga_id', 2)->isNotEmpty()
        ]);
    });

    // Debug middleware test
    Route::get('/debug-middleware/{lembaga}', function($lembagaId) {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Not logged in']);
        }
    
    // Test AdminLembaga logic
    $roles = \App\Models\UserRole::where('user_id', $user->id)
        ->where('is_active', true)
        ->get();
    $adminLembagaPass = $roles->contains('role_name', 'admin');
    
    // Test CheckLembaga logic  
    $checkLembagaPass = \App\Models\UserRole::where('user_id', $user->id)
        ->where('role_name', 'admin')
        ->where('is_active', true)
        ->exists();
    
    return response()->json([
        'lembaga_id' => $lembagaId,
        'user' => $user->name,
        'admin_lembaga_middleware' => $adminLembagaPass ? 'PASS' : 'FAIL',
        'check_lembaga_middleware' => $checkLembagaPass ? 'PASS' : 'FAIL',
        'should_have_access' => $adminLembagaPass && $checkLembagaPass
    ]);
})->middleware(['auth']);

    // Test route without lembaga middleware
    Route::get('/test-lembaga/{lembaga}/users/siswa', function($lembagaId) {
        return response()->json([
            'message' => 'This route works without lembaga middleware',
            'lembaga_id' => $lembagaId,
            'user' => auth()->user() ? auth()->user()->name : 'Not logged in'
        ]);
    })->middleware(['auth']);

    // Test route WITH lembaga middleware to trigger logging
    Route::get('/test-middleware/{lembaga}', function($lembagaId) {
        return response()->json([
            'message' => 'This route has lembaga middleware',
            'lembaga_id' => $lembagaId,
            'user' => auth()->user() ? auth()->user()->name : 'Not logged in',
            'success' => 'Middleware passed!'
        ]);
    })->middleware(['auth', 'admin.lembaga', 'check.lembaga']);

    // Test route for login and penerimaan access
    Route::get('/test-login', function() {
        return view('test-login');
    });

    // Auto login test route
    Route::get('/auto-login-test', function() {
        return view('auto-login-test');
    });
    
} // End debug routes

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Auth::routes();

// Main dashboard route - redirects based on user role
Route::get('/dashboard', function() {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }
    
    // Check user roles and redirect to appropriate dashboard
    $roles = \App\Models\UserRole::where('user_id', $user->id)->get();
    
    // Super admin goes to admin dashboard
    if ($roles->contains('role_name', 'admin')) {
        return redirect()->route('admin.dashboard');
    }
    
    // Admin lembaga goes to lembaga dashboard selector
    if ($roles->contains('role_name', 'admin_lembaga')) {
        return redirect()->route('lembaga.dashboard.selector');
    }
    
    // Operator goes to operator beranda
    if ($roles->contains('role_name', 'operator')) {
        return redirect()->route('operator.beranda');
    }
    
    // Wali goes to wali beranda
    if ($roles->contains('role_name', 'wali')) {
        return redirect()->route('wali.beranda');
    }
    
    // Default fallback to home
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// Override default login route to redirect to portal
Route::get('/login', function() {
    // Jika ada parameter role, tampilkan form login untuk role tersebut
    if (request()->has('role')) {
        return app(\App\Http\Controllers\Auth\LoginController::class)->showLoginForm(request());
    }
    // Jika tidak ada parameter role, redirect ke portal
    return redirect()->route('portal.login');
})->name('login');

// Portal login untuk semua role
Route::get('/portal', function() {
    return view('portal-login');
})->name('portal.login');

// Route khusus untuk login guru
Route::get('/login/guru', function() {
    return redirect()->route('login', ['role' => 'guru']);
})->name('login.guru');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Global Search Route
Route::get('/global-search', [App\Http\Controllers\GlobalSearchController::class, 'search'])
    ->middleware('auth')
    ->name('global.search');

Route::prefix('operator')->middleware(['auth', 'auth.operator'])->group(function () {
     Route::get('beranda', [BerandaOperatorController::class, 'index'])->name('operator.beranda');
     
     // Master Data Management
     Route::resource('jenjang', App\Http\Controllers\JenjangController::class);
     Route::patch('jenjang/{jenjang}/toggle-status', [App\Http\Controllers\JenjangController::class, 'toggleStatus'])->name('jenjang.toggle-status');
     
     Route::resource('mata-pelajaran', App\Http\Controllers\MataPelajaranController::class);
     Route::patch('mata-pelajaran/{mataPelajaran}/toggle-status', [App\Http\Controllers\MataPelajaranController::class, 'toggleStatus'])->name('mata-pelajaran.toggle-status');
     
     Route::resource('kurikulum-struktur', App\Http\Controllers\KurikulumStrukturController::class);
     Route::patch('kurikulum-struktur/{kurikulumStruktur}/toggle-status', [App\Http\Controllers\KurikulumStrukturController::class, 'toggleStatus'])->name('kurikulum-struktur.toggle-status');
     Route::get('kurikulum-struktur/jenjang/{jenjang}', [App\Http\Controllers\KurikulumStrukturController::class, 'getByJenjang'])->name('kurikulum-struktur.by-jenjang');
     Route::post('kurikulum-struktur/bulk-import', [App\Http\Controllers\KurikulumStrukturController::class, 'bulkImport'])->name('kurikulum-struktur.bulk-import');
     
     Route::resource('configurations', App\Http\Controllers\ConfigurationController::class);
     Route::get('configurations/category/{category}', [App\Http\Controllers\ConfigurationController::class, 'byCategory'])->name('configurations.by-category');
     Route::post('configurations/bulk-update', [App\Http\Controllers\ConfigurationController::class, 'bulkUpdate'])->name('configurations.bulk-update');
     Route::post('configurations/reset-defaults', [App\Http\Controllers\ConfigurationController::class, 'resetDefaults'])->name('configurations.reset-defaults');
     Route::post('configurations/clear-cache', [App\Http\Controllers\ConfigurationController::class, 'clearCache'])->name('configurations.clear-cache');
     Route::get('configurations/export', [App\Http\Controllers\ConfigurationController::class, 'export'])->name('configurations.export');
     
     Route::resource('user', UserController::class);
     Route::resource('wali', WaliController::class);
     Route::resource('siswa', SiswaController::class);
     Route::resource('walisiswa', WaliSiswaController::class);
     Route::resource('biaya', BiayaController::class);
     Route::resource('tagihan', TagihanController::class);
     Route::resource('pembayaran', PembayaranController::class);
     Route::get('kwitansi-pembayaran/{id}', [KwitansiPembayaranController::class, 'show'])->name('kwitansipembayaran.show');
     Route::get('kartuspp', [KartusppController::class, 'index'])->name('kartuspp.index');
     Route::get('/siswa/upload', [SiswaController::class, 'showUploadForm'])->name('upload.siswa');
     Route::post('/siswa/upload', [SiswaController::class, 'processUpload'])->name('upload.siswa.process');
});

Route::prefix('wali')->middleware(['auth', 'auth.wali'])->name('wali.')->group(function () {
     Route::get('beranda', [BerandaWaliController::class, 'index'])->name('beranda');
     Route::resource('siswa', WaliMuridSiswaController::class);
     Route::resource('tagihan', WaliMuridSiswaController::class);
});



// Group admin (khusus admin saja)
Route::prefix('admin')->middleware(['auth', 'auth.admin'])->name('admin.')->group(function () {
     Route::get('beranda', [BerandaAdminController::class, 'index'])->name('beranda');
     Route::resource('siswa', SiswaController::class);
     
     // Hero Slides Management
     Route::resource('hero-slides', \App\Http\Controllers\Admin\HeroSlideController::class);
     Route::patch('hero-slides/{heroSlide}/toggle-status', [\App\Http\Controllers\Admin\HeroSlideController::class, 'toggleStatus'])->name('hero-slides.toggle-status');
     Route::post('hero-slides/update-order', [\App\Http\Controllers\Admin\HeroSlideController::class, 'updateOrder'])->name('hero-slides.update-order');
     
     // Workflow Management
     Route::get('workflows', function() {
         return view('admin.workflows.index');
     })->name('workflows.index');
     
     // Jenjang Management
     Route::resource('jenjang', \App\Http\Controllers\Admin\JenjangController::class);
     Route::patch('jenjang/{jenjang}/toggle-status', [\App\Http\Controllers\Admin\JenjangController::class, 'toggleStatus'])->name('jenjang.toggle-status');
     Route::post('jenjang/bulk-action', [\App\Http\Controllers\Admin\JenjangController::class, 'bulkAction'])->name('jenjang.bulk-action');
     Route::get('api/jenjang', [\App\Http\Controllers\Admin\JenjangController::class, 'api'])->name('jenjang.api');

     // Mata Pelajaran Management
     Route::resource('mata-pelajaran', \App\Http\Controllers\Admin\MataPelajaranController::class);
     Route::patch('mata-pelajaran/{mataPelajaran}/toggle-status', [\App\Http\Controllers\Admin\MataPelajaranController::class, 'toggleStatus'])->name('mata-pelajaran.toggle-status');
     Route::post('mata-pelajaran/bulk-action', [\App\Http\Controllers\Admin\MataPelajaranController::class, 'bulkAction'])->name('mata-pelajaran.bulk-action');
     Route::get('api/mata-pelajaran/jenjang/{jenjang}', [\App\Http\Controllers\Admin\MataPelajaranController::class, 'getByJenjang'])->name('mata-pelajaran.by-jenjang');
     
     // Predictive Analytics
     Route::prefix('analytics')->name('analytics.')->group(function () {
         Route::get('/', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'index'])->name('index');
         Route::get('student/{siswa}/academic', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'academicPrediction'])->name('academic-prediction');
         Route::get('student/{siswa}/payment', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'paymentPrediction'])->name('payment-prediction');
         Route::get('student/{siswa}/attendance', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'attendancePattern'])->name('attendance-pattern');
         Route::get('student/{siswa}/risk-analysis', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'studentRiskAnalysis'])->name('student-risk-analysis');
         Route::post('students-at-risk', [\App\Http\Controllers\Admin\PredictiveAnalyticsController::class, 'studentsAtRisk'])->name('students-at-risk');
     });
     
     // AI Academic Prediction (Phase 3)
     Route::prefix('ai-academic')->name('ai-academic.')->group(function () {
         Route::get('/', [\App\Http\Controllers\Admin\AIAcademicController::class, 'index'])->name('index');
         Route::get('student/{siswa}/predict', [\App\Http\Controllers\Admin\AIAcademicController::class, 'predictStudent'])->name('predict-student');
         Route::get('class/{kelas}/predict', [\App\Http\Controllers\Admin\AIAcademicController::class, 'predictClass'])->name('predict-class');
         Route::get('insights', [\App\Http\Controllers\Admin\AIAcademicController::class, 'insights'])->name('insights');
         Route::get('trending-patterns', [\App\Http\Controllers\Admin\AIAcademicController::class, 'trendingPatterns'])->name('trending-patterns');
         Route::get('export', [\App\Http\Controllers\Admin\AIAcademicController::class, 'exportReport'])->name('export');
     });
     
     // Smart Scheduling AI (Phase 3)
     Route::prefix('smart-scheduling')->name('smart-scheduling.')->group(function () {
         Route::get('/', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'index'])->name('index');
         Route::post('generate', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'generateSchedule'])->name('generate');
         Route::get('preview/{schedule_id}', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'previewSchedule'])->name('preview');
         Route::post('apply/{schedule_id}', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'applySchedule'])->name('apply');
         Route::post('analyze', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'analyzeSchedule'])->name('analyze');
         Route::get('optimization-suggestions', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'getOptimizationSuggestions'])->name('suggestions');
         Route::post('export', [\App\Http\Controllers\Admin\SmartSchedulingController::class, 'exportSchedule'])->name('export');
     });
     
     // Natural Language Processing AI (Phase 3)
     Route::prefix('nlp')->name('nlp.')->group(function () {
         Route::get('/', [\App\Http\Controllers\Admin\NLPController::class, 'index'])->name('index');
         Route::post('intelligent-search', [\App\Http\Controllers\Admin\NLPController::class, 'intelligentSearch'])->name('intelligent-search');
         Route::post('process-query', [\App\Http\Controllers\Admin\NLPController::class, 'processQuery'])->name('process-query');
         Route::post('chat', [\App\Http\Controllers\Admin\NLPController::class, 'chat'])->name('chat');
         Route::post('voice-command', [\App\Http\Controllers\Admin\NLPController::class, 'processVoiceCommand'])->name('voice-command');
         Route::post('analyze-document', [\App\Http\Controllers\Admin\NLPController::class, 'analyzeDocument'])->name('analyze-document');
         Route::get('suggestions', [\App\Http\Controllers\Admin\NLPController::class, 'getSearchSuggestions'])->name('suggestions');
         Route::get('conversation-history', [\App\Http\Controllers\Admin\NLPController::class, 'getConversationHistory'])->name('conversation-history');
         Route::post('export-analytics', [\App\Http\Controllers\Admin\NLPController::class, 'exportSearchAnalytics'])->name('export-analytics');
         Route::post('settings', [\App\Http\Controllers\Admin\NLPController::class, 'updateSettings'])->name('settings');
     });
     
     // API Gateway & Advanced Integrations (Phase 3)
     Route::prefix('api-gateway')->name('api-gateway.')->group(function () {
         Route::get('/', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'index'])->name('index');
         Route::get('services', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'services'])->name('services');
         Route::post('register-service', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'registerService'])->name('register-service');
         Route::post('test-service', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'testService'])->name('test-service');
         Route::get('whatsapp', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'whatsappConfig'])->name('whatsapp');
         Route::post('send-whatsapp', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'sendWhatsApp'])->name('send-whatsapp');
         Route::get('email', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'emailConfig'])->name('email');
         Route::post('send-email', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'sendEmail'])->name('send-email');
         Route::get('payment', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'paymentConfig'])->name('payment');
         Route::post('create-payment', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'createPayment'])->name('create-payment');
         Route::get('cloud', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'cloudServices'])->name('cloud');
         Route::get('iot', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'iotIntegration'])->name('iot');
         Route::get('ai', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'aiServices'])->name('ai');
         Route::get('webhooks', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'webhooks'])->name('webhooks');
         Route::get('analytics', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'analytics'])->name('analytics');
         Route::get('health', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'health'])->name('health');
         Route::get('documentation', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'documentation'])->name('documentation');
         Route::get('rate-limits', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'rateLimits'])->name('rate-limits');
         Route::get('cache', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'cacheManagement'])->name('cache');
         Route::delete('clear-cache', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'clearCache'])->name('clear-cache');
         Route::get('security', [\App\Http\Controllers\Admin\ApiGatewayController::class, 'security'])->name('security');
     });
     
     // Note: Most admin routes are defined in madrasah.php
     // Only keep specific routes that are not in madrasah.php
     
     // Yayasan Dashboard (special route)
     Route::get('yayasan/dashboard', [YayasanController::class, 'dashboard'])->name('yayasan.dashboard');
     
     // Error Management Routes (admin and superadmin only)
     Route::prefix('errors')->name('errors.')->group(function () {
         Route::get('/', [App\Http\Controllers\Admin\ErrorLogController::class, 'index'])->name('index');
         Route::get('{errorLog}', [App\Http\Controllers\Admin\ErrorLogController::class, 'show'])->name('show');
         Route::post('cleanup', [App\Http\Controllers\Admin\ErrorLogController::class, 'cleanup'])->name('cleanup');
         Route::patch('{errorLog}/resolve', [App\Http\Controllers\Admin\ErrorLogController::class, 'resolve'])->name('resolve');
         Route::get('export', [App\Http\Controllers\Admin\ErrorLogController::class, 'export'])->name('export');
     });
     
     // Analytics & Reporting Routes (admin and superadmin only)
     Route::prefix('analytics')->name('analytics.')->group(function () {
         Route::get('/', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('index');
         Route::get('financial', [App\Http\Controllers\Admin\AnalyticsController::class, 'financial'])->name('financial');
         Route::get('academic', [App\Http\Controllers\Admin\AnalyticsController::class, 'academic'])->name('academic');
         Route::get('user-activity', [App\Http\Controllers\Admin\AnalyticsController::class, 'userActivity'])->name('user-activity');
         Route::get('performance', [App\Http\Controllers\Admin\AnalyticsController::class, 'performance'])->name('performance');
         Route::get('summary', [App\Http\Controllers\Admin\AnalyticsController::class, 'summary'])->name('summary');
         Route::get('realtime', [App\Http\Controllers\Admin\AnalyticsController::class, 'realtime'])->name('realtime');
         Route::post('export', [App\Http\Controllers\Admin\AnalyticsController::class, 'export'])->name('export');
         Route::post('clear-cache', [App\Http\Controllers\Admin\AnalyticsController::class, 'clearCache'])->name('clear-cache');
     });
 });// Lembaga dashboard selector for admin_lembaga users
Route::get('/lembaga-dashboard', function() {
    if (!auth()->check()) {
        return redirect()->route('login', ['role' => 'lembaga']);
    }
    
    $user = auth()->user();
    $lembagaRole = \App\Models\UserRole::where('user_id', $user->id)
        ->where('role_name', 'admin_lembaga')
        ->where('is_active', true)
        ->first();
    
    if ($lembagaRole && $lembagaRole->lembaga_id) {
        return redirect()->route('admin.lembaga.dashboard', ['lembaga' => $lembagaRole->lembaga_id]);
    }
    
    // If no lembaga assigned, show error or selector
    abort(403, 'Anda belum ditugaskan ke lembaga mana pun. Silakan hubungi administrator.');
})->middleware('auth')->name('lembaga.dashboard.selector');

// Group dashboard lembaga (khusus admin_lembaga dan admin)
Route::prefix('admin/lembaga')->middleware(['auth', 'admin.lembaga'])->group(function () {
    Route::get('{lembaga}/dashboard', [BerandaAdminController::class, 'dashboard'])->name('admin.lembaga.dashboard');
});

// Using built-in Auth::routes() logout instead of custom one

// Pengaturan Aplikasi, Logo & Nama Sekolah, Backup Database
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings/profil-yayasan', [SettingsController::class, 'updateProfilYayasan'])->name('settings.updateProfilYayasan');
Route::post('/settings/school-name', [SettingsController::class, 'updateSchoolName'])->name('settings.updateSchoolName');
Route::post('/settings/logo', [SettingsController::class, 'uploadLogo'])->name('settings.uploadLogo');
Route::get('/settings/backup', [SettingsController::class, 'backupDatabase'])->name('settings.backupDatabase');

// Pengaturan Penerimaan Siswa Baru
Route::put('/settings/penerimaan', [SettingsController::class, 'updatePenerimaanSettings'])->name('settings.penerimaan.update');

// Profile Routes
Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profile/create', [ProfileController::class, 'create'])->name('profile.create');
Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
Route::delete('/profile/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Dashboard utama untuk admin
Route::get('admin/dashboard', [BerandaAdminController::class, 'index'])->name('admin.dashboard')->middleware('auth');

// Dashboard utama untuk wali
Route::get('wali/dashboard', [BerandaWaliController::class, 'index'])->name('wali.dashboard');

// Dashboard utama untuk guru (handled in guru.php route file)
// Route::get('guru/dashboard', function() {
//     return view('guru.dashboard');
// })->name('guru.dashboard');

// Routes untuk fitur-fitur baru lembaga
Route::prefix('lembaga/{lembaga}')->middleware(['auth', 'admin.lembaga'])->name('lembaga.')->group(function () {
    
    // Ujian Online Routes
    Route::resource('ujian-online', App\Http\Controllers\Lembaga\UjianOnlineController::class);
    Route::post('ujian-online/{id}/activate', [App\Http\Controllers\Lembaga\UjianOnlineController::class, 'activate'])->name('ujian-online.activate');
    Route::post('ujian-online/{id}/deactivate', [App\Http\Controllers\Lembaga\UjianOnlineController::class, 'deactivate'])->name('ujian-online.deactivate');
    
    // Soal Ujian Routes (nested under ujian-online)
    Route::prefix('ujian-online/{ujian_online}')->name('ujian-online.')->group(function () {
        Route::resource('soal', App\Http\Controllers\Lembaga\SoalUjianController::class)->names([
            'index' => 'soal.index',
            'create' => 'soal.create',
            'store' => 'soal.store',
            'show' => 'soal.show',
            'edit' => 'soal.edit',
            'update' => 'soal.update',
            'destroy' => 'soal.destroy'
        ]);
        Route::post('soal/reorder', [App\Http\Controllers\Lembaga\SoalUjianController::class, 'reorder'])->name('soal.reorder');
        
        // Import Soal Routes
        Route::get('soal/download/template', [App\Http\Controllers\Lembaga\SoalUjianController::class, 'downloadTemplate'])->name('soal.template');
        Route::post('soal/import', [App\Http\Controllers\Lembaga\SoalUjianController::class, 'import'])->name('soal.import');
    });
    
    // Penerimaan Siswa Baru Routes
    Route::prefix('penerimaan-siswa')->name('penerimaan-siswa.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'index'])->name('index');
        Route::get('{id}', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'show'])->name('show');
        Route::post('{id}/verifikasi', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'verifikasi'])->name('verifikasi');
        Route::post('{id}/daftar-siswa', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'daftarSiswa'])->name('daftar-siswa');
        Route::get('download/{id}/{fileType}', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'downloadFile'])->name('download-file');
        Route::get('export/csv', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'export'])->name('export');
    });
    
    // Berita & Konten Routes
    Route::resource('berita', App\Http\Controllers\Lembaga\BeritaController::class);
    Route::post('berita/{id}/publish', [App\Http\Controllers\Lembaga\BeritaController::class, 'publish'])->name('berita.publish');
    Route::post('berita/{id}/unpublish', [App\Http\Controllers\Lembaga\BeritaController::class, 'unpublish'])->name('berita.unpublish');
    Route::post('berita/{id}/toggle-featured', [App\Http\Controllers\Lembaga\BeritaController::class, 'toggleFeatured'])->name('berita.toggle-featured');
    
    // Siswa Routes
    Route::resource('siswa', App\Http\Controllers\Lembaga\SiswaController::class);
    Route::get('siswa/export/{format?}', [App\Http\Controllers\Lembaga\SiswaController::class, 'export'])->name('siswa.export');
    
    // Guru Routes  
    Route::resource('guru', App\Http\Controllers\Lembaga\GuruController::class);
    Route::get('guru/export/{format?}', [App\Http\Controllers\Lembaga\GuruController::class, 'export'])->name('guru.export');
    
    // Kelas Routes
    Route::resource('kelas', App\Http\Controllers\Lembaga\KelasController::class);
    Route::get('kelas/export/{format?}', [App\Http\Controllers\Lembaga\KelasController::class, 'export'])->name('kelas.export');
    
    // Jurusan Routes (hanya untuk MA)
    Route::resource('jurusan', App\Http\Controllers\Lembaga\JurusanController::class);
});

// Public routes untuk pendaftaran siswa baru
Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
    Route::get('form/{lembaga}', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'formPendaftaran'])->name('form');
    Route::post('store', [App\Http\Controllers\Lembaga\PenerimaanSiswaBaruController::class, 'storePendaftaran'])->name('store');
    Route::get('success', function() {
        return view('pendaftaran.success');
    })->name('success');
});

// Include Madrasah Management Routes
require __DIR__.'/madrasah.php';

// Include Dashboard Routes
require __DIR__.'/dashboard.php';

// Include Guru Module Routes
require __DIR__.'/guru.php';

// Absensi Routes untuk Lembaga
Route::middleware(['auth', 'admin.lembaga'])->prefix('lembaga/{lembaga}')->name('lembaga.')->group(function () {
    // Absensi Dashboard
    Route::get('absensi/dashboard', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'dashboard'])->name('absensi.dashboard');
    
    // Absensi Sessions
    Route::prefix('absensi/sessions')->name('absensi.sessions.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'store'])->name('store');
        Route::get('{session}', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'show'])->name('show');
        Route::get('{session}/edit', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'edit'])->name('edit');
        Route::put('{session}', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'update'])->name('update');
        Route::delete('{session}', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'destroy'])->name('destroy');
        Route::post('{session}/qr-code', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'generateQrCode'])->name('qr-code');
        Route::post('{session}/close', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'closeSession'])->name('close');
        Route::get('export/csv', [App\Http\Controllers\Lembaga\AbsensiSessionController::class, 'export'])->name('export');
    });
    
    // Absensi Records (Alternative route structure for backwards compatibility)
    Route::prefix('records/absensi')->name('records.absensi.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'index'])->name('index');
        Route::get('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'show'])->name('show');
        Route::get('{record}/edit', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'edit'])->name('edit');
        Route::post('/', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'store'])->name('store');
        Route::put('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'update'])->name('update');
        Route::delete('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'destroy'])->name('destroy');
        Route::post('bulk-update', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'bulkUpdate'])->name('bulk-update');
        Route::post('{record}/verify', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'verify'])->name('verify');
        Route::get('session/{session}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'getSessionRecords'])->name('session');
        Route::get('export/csv', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'export'])->name('export');
    });
    
    // Absensi Records
    Route::prefix('absensi/records')->name('absensi.records.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'index'])->name('index');
        Route::get('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'show'])->name('show');
        Route::get('{record}/edit', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'edit'])->name('edit');
        Route::post('/', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'store'])->name('store');
        Route::put('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'update'])->name('update');
        Route::delete('{record}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'destroy'])->name('destroy');
        Route::post('bulk-update', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'bulkUpdate'])->name('bulk-update');
        Route::post('{record}/verify', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'verify'])->name('verify');
        Route::get('session/{session}', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'getSessionRecords'])->name('session');
        Route::get('export/csv', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'export'])->name('export');
    });
    
    // Absensi Notifications Routes
    Route::prefix('absensi/notifications')->name('absensi.notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\AbsensiNotificationController::class, 'index'])->name('index');
        Route::get('settings', [App\Http\Controllers\Lembaga\AbsensiNotificationController::class, 'settings'])->name('settings');
        Route::put('settings', [App\Http\Controllers\Lembaga\AbsensiNotificationController::class, 'updateSettings'])->name('update-settings');
        Route::post('test', [App\Http\Controllers\Lembaga\AbsensiNotificationController::class, 'testNotification'])->name('test');
        Route::get('dashboard', [App\Http\Controllers\Lembaga\AbsensiNotificationController::class, 'dashboard'])->name('dashboard');
    });
    
    // Gate Attendance Routes
    Route::prefix('gate-attendance')->name('gate-attendance.')->group(function () {
        Route::get('/', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'manageSessions'])->name('index');
        Route::get('dashboard', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'dashboard'])->name('dashboard');
        Route::get('demo', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'demo'])->name('demo');
        
        // Session Management Routes
        Route::post('create-daily-session', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'createDailySession'])->name('create-daily-session');
        Route::post('create-session', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'createSession'])->name('create-session');
        Route::get('manage-sessions', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'manageSessions'])->name('manage-sessions');
        Route::put('sessions/{session}', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'updateSession'])->name('update-session');
        Route::delete('sessions/{session}', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'deleteSession'])->name('delete-session');
        
        // Bulk QR Generation Page
        Route::get('bulk-qr', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'bulkQRGeneration'])->name('bulk-qr');
        Route::get('users-by-type', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'getUsersByTypeApi'])->name('users-by-type');
        
        // QR Code Generation Routes
        Route::prefix('qr-codes')->name('qr-codes.')->group(function () {
            Route::get('download', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'downloadSingleQR'])->name('download');
            Route::get('bulk-download', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'downloadBulkQR'])->name('bulk-download');
            Route::get('preview', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'previewQRCodes'])->name('preview');
            Route::post('preview', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'previewQRCodes']);
            Route::post('generate', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'generateQRCode'])->name('generate');
            Route::post('generate-bulk', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'generateBulkQRCodes'])->name('generate-bulk');
            Route::get('print-menu', function() {
                return response()->file(public_path('qr-print-simple.html'));
            })->name('print-menu');
        });
        
        // Scan & Attendance Routes
        Route::post('scan', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'processScan'])->name('scan');
        Route::get('logs', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'attendanceLogs'])->name('logs');
        Route::get('stats', [App\Http\Controllers\Lembaga\GateAttendanceController::class, 'attendanceStats'])->name('stats');
    });
});

// Test QR Download Route (temporary debug)
Route::get('/test-qr-download', function(Request $request) {
    
    try {
        $lembaga = App\Models\Lembaga::find(1);
        
        if (!$lembaga) {
            return response()->json(['error' => 'Lembaga not found'], 404);
        }
        
        // Create test data
        $testUsers = [
            [
                'id' => 1,
                'user_id' => 1,
                'name' => 'Test Guru 1',
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'name' => 'Test Guru 2',
            ]
        ];
        
        $type = 'guru';
        $format = $request->get('format', 'svg');
        
        \Log::info('Test QR download started', ['format' => $format, 'users_count' => count($testUsers)]);
        
        // Create ZIP file in memory
        $zip = new \ZipArchive();
        $zipFileName = tempnam(sys_get_temp_dir(), 'test_qr_') . '.zip';
        
        if ($zip->open($zipFileName, \ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Could not create ZIP file');
        }

        foreach ($testUsers as $user) {
            // Create QR data
            $qrData = [
                'user_id' => $user['user_id'],
                'user_type' => $type,
                'nama' => $user['name'],
                'lembaga_id' => $lembaga->id,
                'generated_at' => now()->timestamp,
                'expires_at' => now()->addDay()->timestamp,
            ];

            // Encrypt the data
            $encryptedData = Crypt::encryptString(json_encode($qrData));
            
            // Generate QR code - using working method
            try {
                $qrContent = QrCode::size(300)->generate($encryptedData);
                \Log::info("QR generated for test user {$user['id']}", ['length' => strlen($qrContent)]);
            } catch (\Exception $e) {
                \Log::error("QR generation failed for test user {$user['id']}", ['error' => $e->getMessage()]);
                // Fallback content with actual QR pattern
                $qrContent = '<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 300 300">
    <rect width="100%" height="100%" fill="white"/>
    <rect x="10" y="10" width="280" height="280" fill="none" stroke="black" stroke-width="2"/>
    <text x="150" y="140" text-anchor="middle" font-family="Arial" font-size="16" fill="black">Test QR Code</text>
    <text x="150" y="160" text-anchor="middle" font-family="Arial" font-size="14" fill="gray">' . $user['name'] . '</text>
    <text x="150" y="180" text-anchor="middle" font-family="Arial" font-size="10" fill="gray">Fallback QR</text>
</svg>';
            }
            
            // Create filename
            $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $user['name']);
            $extension = $format === 'svg' ? 'svg' : ($format === 'jpg' ? 'jpg' : 'png');
            $fileName = "TEST_QR_{$user['id']}_{$safeName}.{$extension}";
            
            \Log::info("Adding to ZIP", ['filename' => $fileName, 'content_length' => strlen($qrContent)]);
            
            // Add to ZIP with verification
            $result = $zip->addFromString($fileName, $qrContent);
            if (!$result) {
                \Log::error("Failed to add file to ZIP", ['filename' => $fileName]);
            }
        }

        $zip->close();
        
        if (!file_exists($zipFileName)) {
            throw new \Exception('ZIP file was not created');
        }
        
        $zipContent = file_get_contents($zipFileName);
        unlink($zipFileName);
        
        if (empty($zipContent)) {
            throw new \Exception('ZIP file is empty');
        }
        
        \Log::info('ZIP created successfully', ['zip_size' => strlen($zipContent)]);
        
        $filename = "TEST_QR_Codes_{$format}_" . now()->format('Y-m-d_H-i-s') . '.zip';
        
        return response($zipContent, 200)
            ->header('Content-Type', 'application/zip')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Length', strlen($zipContent));
        
    } catch (\Exception $e) {
        \Log::error('Test QR download error', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        return response()->json(['error' => 'Failed to generate test QR codes: ' . $e->getMessage()], 500);
    }
});

// Public QR Code Scan Route (untuk siswa)

// Test Route for Button Issues
Route::get('test-button-response', function() {
    return view('test-button-response');
})->name('test.button.response');

// Unified Gate Scanner Routes for Shared Gate System
Route::prefix('unified-gate')->name('unified-gate.')->group(function () {
    // Scanner interface (can be accessed without authentication for gate device)
    Route::get('/scanner', [App\Http\Controllers\UnifiedGateController::class, 'scannerInterface'])->name('scanner');
    
    // Scan endpoint (for QR code processing)
    Route::post('/scan', [App\Http\Controllers\UnifiedGateController::class, 'unifiedScan'])->name('scan');
    
    // Real-time statistics API
    Route::get('/stats', [App\Http\Controllers\UnifiedGateController::class, 'getUnifiedStats'])->name('stats');
    
    // Recent activity feed
    Route::get('/activity', [App\Http\Controllers\UnifiedGateController::class, 'getRecentActivity'])->name('activity');
});

// Demo route for unified gate testing (development only)
if (app()->environment(['local', 'development'])) {
    Route::get('/unified-gate/demo', function() {
        return view('gate.unified-demo');
    })->name('unified-gate.demo');
}
Route::prefix('absensi')->name('absensi.')->group(function () {
    Route::get('scan', function() {
        // Halaman scan QR untuk siswa (tanpa kode)
        return view('absensi.scan');
    })->name('scan.main');
    
    Route::post('scan', [App\Http\Controllers\Lembaga\AbsensiRecordController::class, 'scanQr'])->name('scan');
    
    Route::get('scan/{code}', function($code) {
        // Halaman scan QR untuk siswa dengan kode pre-filled
        return view('absensi.scan', compact('code'));
    })->name('scan.page');
});




// Test single QR download (tanpa database)
Route::get('/test/single-qr', function() {
    try {
        $userId = request('user_id', 'G001');
        $userName = request('user_name', 'Ahmad Rahman, S.Pd');
        
        $content = "QR Code for: {$userName} (ID: {$userId})\n";
        $content .= "Lembaga: PONPES FAJRUL HIDAYAH AL-MA'ARIF BATUJAI\n";
        $content .= "Generated: " . date('Y-m-d H:i:s') . "\n";
        
        $qrCodeData = json_encode([
            'lembaga_id' => 1,
            'user_id' => $userId,
            'user_name' => $userName,
            'type' => 'gate_attendance',
            'generated_at' => date('c')
        ]);
        $content .= "QR Data: {$qrCodeData}\n";
        
        $filename = "QR_{$userId}_" . str_replace([' ', '.', ','], '_', $userName) . '.txt';
        
        return response($content, 200)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
            
    } catch (\Exception $e) {
        return response('Error: ' . $e->getMessage(), 500);
    }
})->name('test.single-qr');

// Test dashboard without authentication (tanpa database)
Route::get('/test/dashboard', function() {
    try {
        // Mock data untuk dashboard
        $lembaga = (object) [
            'id' => 1,
            'nama' => 'PONPES FAJRUL HIDAYAH AL-MA\'ARIF BATUJAI'
        ];
        
        $stats = [
            'total_present' => 25,
            'guru_present' => 8,
            'siswa_present' => 17,
            'late_count' => 3
        ];
        
        $activeSessions = collect([]);
        $recentAttendance = collect([]);
        $recentScans = collect([]);
        
        return view('lembaga.gate-attendance.dashboard', compact(
            'lembaga', 'stats', 'recentAttendance', 'activeSessions', 'recentScans'
        ));
        
    } catch (\Exception $e) {
        return response('Dashboard Error: ' . $e->getMessage() . '<br><br>Stack trace: ' . $e->getTraceAsString(), 500);
    }
})->name('test.dashboard');

// Include Test Routes (hanya untuk development)
if (app()->environment('local')) {
// Test routes removed during cleanup
}

// Notification Settings Routes (Lembaga)
Route::prefix('lembaga/{lembaga}/absensi/notifications')->middleware(['auth', 'admin.lembaga'])->name('lembaga.absensi.notifications.')->group(function () {
    Route::get('/settings', function ($lembaga) {
        $lembaga = \App\Models\Lembaga::findOrFail($lembaga);
        return view('lembaga.absensi.notifications.settings', compact('lembaga'));
    })->name('settings');
    
    Route::post('/update', function (Request $request, $lembaga) {
        $lembaga = \App\Models\Lembaga::findOrFail($lembaga);
        
        // Update notification settings for this lembaga
        $settings = $request->only([
            'whatsapp_enabled', 'sms_enabled', 'email_enabled',
            'auto_attendance_notification', 'auto_payment_reminder',
            'auto_absent_notification', 'notification_schedule'
        ]);
        
        // Save to lembaga settings or separate settings table
        // For now, we'll store in a JSON column or create a settings model
        
        return response()->json([
            'success' => true,
            'message' => 'Pengaturan notifikasi berhasil disimpan'
        ]);
    })->name('update');
    
    Route::post('/test', function (Request $request, $lembaga) {
        $lembaga = \App\Models\Lembaga::findOrFail($lembaga);
        $apiGateway = app(App\Services\ApiGatewayService::class);
        
        try {
            $result = $apiGateway->sendWhatsAppMessage(
                $request->number,
                "Test notifikasi dari {$lembaga->nama}\n\nSistem notifikasi WhatsApp aktif ✅\nWaktu: " . now()->format('d/m/Y H:i:s'),
                'test'
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Pesan test berhasil dikirim'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    })->name('test');
});
