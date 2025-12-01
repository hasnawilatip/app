<?php

// Demo Gate Attendance System
// Test file untuk simulasi sistem absensi gerbang sekolah

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Lembaga;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\GateAttendanceSession;
use App\Models\PersonalQrCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;

echo "🚪 DEMO GATE ATTENDANCE SYSTEM\n";
echo "================================\n\n";

try {
    // 1. Get first lembaga for demo
    $lembaga = Lembaga::with(['guru', 'siswa'])->first();
    if (!$lembaga) {
        echo "❌ Tidak ada lembaga ditemukan. Jalankan seeder dulu.\n";
        exit;
    }

    echo "🏫 Lembaga: {$lembaga->nama}\n";
    echo "👥 Total Guru: " . $lembaga->guru->count() . "\n";
    echo "👥 Total Siswa: " . $lembaga->siswa->count() . "\n\n";

    // 2. Create daily sessions
    echo "📅 MEMBUAT SESSION HARIAN...\n";
    echo "----------------------------\n";

    $today = Carbon::today();
    $sessionTypes = [
        [
            'type' => 'masuk_guru',
            'jam_mulai' => '06:00:00',
            'jam_selesai' => '09:00:00',
            'batas_terlambat' => '07:30:00'
        ],
        [
            'type' => 'masuk_siswa',
            'jam_mulai' => '06:30:00',
            'jam_selesai' => '08:00:00',
            'batas_terlambat' => '07:30:00'
        ],
        [
            'type' => 'pulang_siswa',
            'jam_mulai' => '13:30:00',
            'jam_selesai' => '15:00:00',
            'batas_terlambat' => null
        ],
        [
            'type' => 'pulang_guru',
            'jam_mulai' => '14:00:00',
            'jam_selesai' => '17:00:00',
            'batas_terlambat' => null
        ]
    ];

    // Delete existing sessions for today (for demo)
    GateAttendanceSession::where('lembaga_id', $lembaga->id)
        ->where('session_date', $today)
        ->delete();

    foreach ($sessionTypes as $sessionType) {
        $session = GateAttendanceSession::create([
            'lembaga_id' => $lembaga->id,
            'session_date' => $today,
            'session_type' => $sessionType['type'],
            'jam_mulai' => $sessionType['jam_mulai'],
            'jam_selesai' => $sessionType['jam_selesai'],
            'batas_terlambat' => $sessionType['batas_terlambat'],
            'qr_code' => 'GATE_' . $lembaga->id . '_' . $sessionType['type'] . '_' . $today->format('Ymd') . '_' . substr(md5(uniqid()), 0, 8),
            'status' => 'aktif',
            'lokasi_gate' => 'Gerbang Utama',
            'created_by' => 1
        ]);

        echo "✅ Session '{$sessionType['type']}' created (ID: {$session->id})\n";
    }

    // 3. Generate Personal QR Codes for some users
    echo "\n🔐 MEMBUAT PERSONAL QR CODES...\n";
    echo "--------------------------------\n";

    // Clear existing QR codes for demo
    PersonalQrCode::where('user_id', '>', 0)->delete();

    // Generate for first 3 guru
    $gurus = $lembaga->guru()->with('user')->take(3)->get();
    foreach ($gurus as $guru) {
        if (!$guru->user) continue;

        $qrData = [
            'user_id' => $guru->user_id,
            'user_type' => 'guru',
            'nama' => $guru->nama,
            'lembaga_id' => $lembaga->id,
            'generated_at' => now()->timestamp,
            'expires_at' => now()->addDay()->timestamp,
            'hash' => hash('sha256', $guru->user_id . 'guru' . date('Y-m-d') . config('app.key'))
        ];

        $encryptedData = Crypt::encryptString(json_encode($qrData));

        $personalQr = PersonalQrCode::create([
            'user_id' => $guru->user_id,
            'user_type' => 'guru',
            'user_reference_id' => $guru->id,
            'qr_code_hash' => hash('sha256', $encryptedData),
            'qr_code_data' => $encryptedData,
            'expires_at' => now()->addDay(),
            'is_active' => true
        ]);

        echo "✅ QR Code untuk Guru: {$guru->nama} (ID: {$personalQr->id})\n";
    }

    // Generate for first 5 siswa
    $siswas = $lembaga->siswa()->with('user')->take(5)->get();
    foreach ($siswas as $siswa) {
        if (!$siswa->user) continue;

        $qrData = [
            'user_id' => $siswa->user_id,
            'user_type' => 'siswa',
            'nama' => $siswa->nama,
            'lembaga_id' => $lembaga->id,
            'generated_at' => now()->timestamp,
            'expires_at' => now()->addDay()->timestamp,
            'hash' => hash('sha256', $siswa->user_id . 'siswa' . date('Y-m-d') . config('app.key'))
        ];

        $encryptedData = Crypt::encryptString(json_encode($qrData));

        $personalQr = PersonalQrCode::create([
            'user_id' => $siswa->user_id,
            'user_type' => 'siswa',
            'user_reference_id' => $siswa->id,
            'qr_code_hash' => hash('sha256', $encryptedData),
            'qr_code_data' => $encryptedData,
            'expires_at' => now()->addDay(),
            'is_active' => true
        ]);

        echo "✅ QR Code untuk Siswa: {$siswa->nama} (ID: {$personalQr->id})\n";
    }

    // 4. Show statistics
    echo "\n📊 STATISTIK SISTEM\n";
    echo "-------------------\n";
    
    $totalSessions = GateAttendanceSession::where('lembaga_id', $lembaga->id)
        ->where('session_date', $today)
        ->count();
    
    $totalQrCodes = PersonalQrCode::where('is_active', true)->count();

    echo "📅 Session hari ini: {$totalSessions}\n";
    echo "🔐 Personal QR Codes: {$totalQrCodes}\n";
    echo "🏫 Lembaga: {$lembaga->nama}\n";

    // 5. Demo URLs
    echo "\n🌐 DEMO URLs\n";
    echo "------------\n";
    echo "🔗 Gate Attendance Demo: /lembaga/{$lembaga->id}/gate-attendance/demo\n";
    echo "🔗 Gate Dashboard: /lembaga/{$lembaga->id}/gate-attendance/dashboard\n";
    echo "🔗 Gate Index: /lembaga/{$lembaga->id}/gate-attendance/\n";

    // 6. Next Steps
    echo "\n📋 LANGKAH SELANJUTNYA\n";
    echo "----------------------\n";
    echo "1. ✅ Database tables created\n";
    echo "2. ✅ Sample sessions created\n";  
    echo "3. ✅ Personal QR codes generated\n";
    echo "4. 🔄 Visit demo URL untuk melihat interface\n";
    echo "5. 🔄 Setup hardware scanner di gerbang\n";
    echo "6. 🔄 Configure WhatsApp notification\n";
    echo "7. 🔄 Training untuk admin & user\n";

    echo "\n✅ DEMO SETUP SELESAI!\n";
    echo "Kunjungi URL demo untuk melihat sistem Gate Attendance bekerja.\n\n";

    // 7. Show QR Code samples
    echo "📱 SAMPLE QR CODES (untuk testing)\n";
    echo "----------------------------------\n";
    
    $sampleQrs = PersonalQrCode::where('is_active', true)
        ->take(3)
        ->get();

    foreach ($sampleQrs as $qr) {
        echo "👤 User ID: {$qr->user_id} ({$qr->user_type})\n";
        echo "🔐 QR Hash: " . substr($qr->qr_code_hash, 0, 20) . "...\n";
        echo "⏰ Expires: " . $qr->expires_at->format('d/m/Y H:i') . "\n\n";
    }

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
