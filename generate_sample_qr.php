<?php
// Generate sample QR codes untuk testing scan
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Crypt;

echo "Generating Sample QR Codes for Scan Testing\n";
echo "==========================================\n\n";

$lembagaId = 1;

// Get sample users from database
$guru = DB::table('guru')
    ->join('users', 'guru.user_id', '=', 'users.id')
    ->where('guru.lembaga_id', $lembagaId)
    ->select('guru.id', 'users.id as user_id', 'users.name', 'guru.jabatan as role')
    ->first();

$siswa = DB::table('siswas')
    ->join('users', 'siswas.user_id', '=', 'users.id')
    ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
    ->where('siswas.lembaga_id', $lembagaId)
    ->select('siswas.id', 'users.id as user_id', 'users.name', 'kelas.nama_kelas as kelas')
    ->first();

if ($guru) {
    echo "✓ Sample Guru: {$guru->name} ({$guru->role})\n";
    
    // Create QR data for guru
    $qrData = json_encode([
        'lembaga_id' => $lembagaId,
        'user_id' => $guru->user_id,
        'user_name' => $guru->name,
        'type' => 'gate_attendance',
        'role' => $guru->role,
        'generated_at' => now()->toISOString()
    ]);
    
    // Generate QR code
    $qrCodeSvg = QrCode::size(300)->generate($qrData);
    file_put_contents("qr_guru_sample.svg", $qrCodeSvg);
    echo "  - QR Code saved: qr_guru_sample.svg\n";
    echo "  - QR Data: " . substr($qrData, 0, 80) . "...\n";
}

if ($siswa) {
    echo "\n✓ Sample Siswa: {$siswa->name} ({$siswa->kelas})\n";
    
    // Create QR data for siswa
    $qrData = json_encode([
        'lembaga_id' => $lembagaId,
        'user_id' => $siswa->user_id,
        'user_name' => $siswa->name,
        'type' => 'gate_attendance',
        'role' => $siswa->kelas ?? 'Siswa',
        'generated_at' => now()->toISOString()
    ]);
    
    // Generate QR code
    $qrCodeSvg = QrCode::size(300)->generate($qrData);
    file_put_contents("qr_siswa_sample.svg", $qrCodeSvg);
    echo "  - QR Code saved: qr_siswa_sample.svg\n";
    echo "  - QR Data: " . substr($qrData, 0, 80) . "...\n";
}

echo "\n==========================================\n";
echo "✅ Sample QR codes generated for testing!\n";
echo "\nTest URLs:\n";
echo "- Demo Scanner: http://localhost:8000/lembaga/1/gate-attendance/demo\n";
echo "- Dashboard: http://localhost:8000/lembaga/1/gate-attendance/dashboard\n";
echo "\nFiles generated:\n";
echo "- qr_guru_sample.svg (untuk test scan guru)\n";
echo "- qr_siswa_sample.svg (untuk test scan siswa)\n";
echo "\n🔍 Buka demo scanner dan test dengan QR codes ini!\n";
