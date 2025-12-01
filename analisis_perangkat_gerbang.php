<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;

echo "📊 ANALISIS JENJANG SEKOLAH\n";
echo "===========================\n\n";

// Get basic counts
$totalJenjang = Jenjang::count();
$totalKelas = Kelas::count();
$totalSiswa = Siswa::count();
$totalGuru = Guru::count();

echo "📈 RINGKASAN DATA:\n";
echo "- Total Jenjang: {$totalJenjang}\n";
echo "- Total Kelas: {$totalKelas}\n";
echo "- Total Siswa: {$totalSiswa} orang\n";
echo "- Total Guru: {$totalGuru} orang\n";
echo "- Total Pengguna: " . ($totalSiswa + $totalGuru) . " orang\n\n";

// Get jenjang details
$jenjangs = Jenjang::all();
foreach ($jenjangs as $jenjang) {
    echo "🎓 {$jenjang->nama}\n";
    echo "   └─ Tingkat: {$jenjang->tingkat_awal} - {$jenjang->tingkat_akhir}\n";
    
    // Count kelas by tingkat in this jenjang
    for ($tingkat = $jenjang->tingkat_awal; $tingkat <= $jenjang->tingkat_akhir; $tingkat++) {
        $kelasCount = Kelas::where('tingkat', $tingkat)->count();
        $siswaCount = Kelas::where('tingkat', $tingkat)->withCount('siswa')->get()->sum('siswa_count');
        echo "   └─ Tingkat {$tingkat}: {$kelasCount} kelas, {$siswaCount} siswa\n";
    }
    echo "\n";
}

echo "💡 REKOMENDASI PERANGKAT GERBANG:\n";
echo "=================================\n\n";

$totalUsers = $totalSiswa + $totalGuru;

echo "📱 BERDASARKAN VOLUME PENGGUNA ({$totalUsers} orang):\n\n";

if ($totalUsers <= 200) {
    echo "✅ REKOMENDASI: SATU PERANGKAT\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "👍 MENGAPA SATU PERANGKAT CUKUP:\n";
    echo "   • Volume pengguna masih manageable\n";
    echo "   • Hemat biaya dan maintenance\n";
    echo "   • Sistem sudah auto-detect jenjang dari QR\n";
    echo "   • Database terpusat untuk semua data\n\n";
    
    echo "🛠️ SETUP YANG DIBUTUHKAN:\n";
    echo "   1. 1 tablet Android (RAM 3GB+)\n";
    echo "   2. Aplikasi web browser\n";
    echo "   3. Koneksi WiFi stabil\n";
    echo "   4. Power bank untuk backup\n\n";
    
} elseif ($totalUsers <= 500) {
    echo "⚖️ REKOMENDASI: 2-3 PERANGKAT\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "💡 OPSI IMPLEMENTASI:\n\n";
    
    echo "   📱 OPSI A: 2 PERANGKAT (Recommended)\n";
    echo "   • 1 perangkat untuk tingkat rendah\n";
    echo "   • 1 perangkat untuk tingkat tinggi\n";
    echo "   • Balance traffic load\n\n";
    
    echo "   📱 OPSI B: 3 PERANGKAT (per jenjang)\n";
    echo "   • 1 perangkat per jenjang\n";
    echo "   • Pemisahan clear per level\n";
    echo "   • Bisa ditempatkan di lokasi berbeda\n\n";
    
} else {
    echo "🚨 VOLUME TINGGI: 3+ PERANGKAT\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "   • Minimum 1 perangkat per jenjang\n";
    echo "   • Pertimbangkan multiple entry points\n";
    echo "   • Setup queue management system\n\n";
}

echo "🔧 KONFIGURASI SISTEM (SUDAH SIAP):\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Multi-device support ready\n";
echo "✅ QR Code contains user type & level info\n";
echo "✅ Real-time sync antar perangkat\n";
echo "✅ Centralized database\n";
echo "✅ Session management per hari\n";
echo "✅ Reporting dashboard terpusat\n\n";

echo "💰 ESTIMASI BIAYA:\n";
echo "━━━━━━━━━━━━━━━━━━━━\n";
echo "📱 1 Perangkat: ~Rp 500.000\n";
echo "   • Tablet Android 4/32GB\n";
echo "   • Casing + screen protector\n\n";

echo "📱 2 Perangkat: ~Rp 1.000.000\n";
echo "   • 2x Tablet setup\n";
echo "   • Labeling jenjang\n\n";

echo "📱 3 Perangkat: ~Rp 1.500.000\n";
echo "   • 3x Tablet setup lengkap\n";
echo "   • Mounting brackets optional\n\n";

echo "🚀 STRATEGI IMPLEMENTASI:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "FASE 1: MULAI DENGAN 1 PERANGKAT\n";
echo "   ✓ Test sistem & user adoption\n";
echo "   ✓ Monitor peak time traffic\n";
echo "   ✓ Evaluate user experience\n\n";

echo "FASE 2: SCALE UP JIKA DIPERLUKAN\n";
echo "   ✓ Tambah perangkat saat ada bottleneck\n";
echo "   ✓ Setup load balancing\n";
echo "   ✓ Optimize placement location\n\n";

echo "📍 REKOMENDASI PENEMPATAN:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
if ($totalUsers <= 200) {
    echo "🏫 1 PERANGKAT: Pintu gerbang utama\n";
    echo "   • Central location untuk semua jenjang\n";
    echo "   • Easy monitoring\n";
} else {
    echo "🏫 MULTIPLE PERANGKAT:\n";
    echo "   • Gerbang utama: Perangkat master\n";
    echo "   • Area parkir: Perangkat secondary\n";
    echo "   • Dekat kantor: Backup access\n";
}

echo "\n🎯 KESIMPULAN:\n";
echo "━━━━━━━━━━━━━━━\n";
if ($totalUsers <= 200) {
    echo "👉 MULAI dengan 1 PERANGKAT\n";
    echo "👉 Sistem Gate Attendance sudah READY\n";
    echo "👉 Bisa langsung implementasi besok\n";
} else {
    echo "👉 PERSIAPKAN 2-3 PERANGKAT\n";
    echo "👉 Setup bertahap untuk smooth transition\n";
    echo "👉 Monitor usage pattern untuk optimization\n";
}

echo "\n💻 AKSES DEMO: http://localhost:8000/lembaga/1/gate-attendance/demo\n";

?>
