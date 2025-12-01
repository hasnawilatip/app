<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DEMO WHATSAPP GATEWAY INTEGRATION ===\n\n";

// Demo 1: Absensi QR Code Notification
echo "1. DEMO NOTIFIKASI ABSENSI QR CODE:\n";
echo "-----------------------------------\n";

// Simulasi data absensi
$siswa = (object) [
    'id' => 1,
    'nama' => 'Ahmad Fadlan',
    'kelas' => 'VII A',
    'wali' => (object) [
        'nama' => 'Bapak Ahmad',
        'telepon' => '081234567890'
    ]
];

$session = (object) [
    'id' => 1,
    'tanggal' => '2025-08-19',
    'jam_mulai' => '07:00',
    'mata_pelajaran' => 'Matematika',
    'lembaga' => (object) ['nama' => 'MTs Al-Hidayah']
];

// Template pesan absensi
$pesanAbsensi = "🎓 NOTIFIKASI ABSENSI\n\n" .
               "Kepada Yth. {$siswa->wali->nama},\n\n" .
               "Kami informasikan bahwa:\n" .
               "👤 Nama: {$siswa->nama}\n" .
               "📚 Kelas: {$siswa->kelas}\n" .
               "📅 Tanggal: {$session->tanggal}\n" .
               "⏰ Jam: {$session->jam_mulai}\n" .
               "📖 Mata Pelajaran: {$session->mata_pelajaran}\n" .
               "📍 Status: HADIR ✅\n\n" .
               "Terima kasih.\n" .
               "Salam, {$session->lembaga->nama}";

echo "Target: {$siswa->wali->telepon}\n";
echo "Pesan:\n{$pesanAbsensi}\n\n";

// Demo 2: Payment Reminder Notification
echo "2. DEMO NOTIFIKASI PEMBAYARAN:\n";
echo "------------------------------\n";

// Simulasi data pembayaran
$tagihan = (object) [
    'id' => 'INV-2025-001',
    'siswa' => $siswa,
    'jenis_biaya' => 'SPP Bulan Agustus 2025',
    'jumlah' => 350000,
    'tanggal_jatuh_tempo' => '2025-08-25',
    'status' => 'belum_lunas'
];

$pesanPembayaran = "💰 REMINDER PEMBAYARAN\n\n" .
                  "Kepada Yth. {$siswa->wali->nama},\n\n" .
                  "Detail Tagihan:\n" .
                  "👤 Nama Siswa: {$siswa->nama}\n" .
                  "📋 Jenis Biaya: {$tagihan->jenis_biaya}\n" .
                  "💵 Jumlah: Rp " . number_format($tagihan->jumlah, 0, ',', '.') . "\n" .
                  "📅 Jatuh Tempo: {$tagihan->tanggal_jatuh_tempo}\n" .
                  "📊 Status: BELUM LUNAS ⚠️\n\n" .
                  "Mohon segera lakukan pembayaran sebelum jatuh tempo.\n\n" .
                  "Link Pembayaran: http://localhost:8000/pembayaran/{$tagihan->id}\n\n" .
                  "Terima kasih.\n" .
                  "Salam, {$session->lembaga->nama}";

echo "Target: {$siswa->wali->telepon}\n";
echo "Pesan:\n{$pesanPembayaran}\n\n";

// Demo 3: Payment Confirmation
echo "3. DEMO KONFIRMASI PEMBAYARAN:\n";
echo "------------------------------\n";

$pembayaran = (object) [
    'id' => 'PAY-2025-001',
    'jumlah_bayar' => 350000,
    'tanggal_bayar' => '2025-08-19',
    'metode' => 'Transfer Bank',
    'status' => 'berhasil'
];

$pesanKonfirmasi = "✅ PEMBAYARAN BERHASIL\n\n" .
                  "Kepada Yth. {$siswa->wali->nama},\n\n" .
                  "Pembayaran telah kami terima:\n" .
                  "👤 Nama Siswa: {$siswa->nama}\n" .
                  "🧾 No. Pembayaran: {$pembayaran->id}\n" .
                  "💵 Jumlah: Rp " . number_format($pembayaran->jumlah_bayar, 0, ',', '.') . "\n" .
                  "📅 Tanggal: {$pembayaran->tanggal_bayar}\n" .
                  "💳 Metode: {$pembayaran->metode}\n" .
                  "✅ Status: BERHASIL\n\n" .
                  "Kwitansi digital: http://localhost:8000/kwitansi/{$pembayaran->id}\n\n" .
                  "Terima kasih atas pembayarannya.\n" .
                  "Salam, {$session->lembaga->nama}";

echo "Target: {$siswa->wali->telepon}\n";
echo "Pesan:\n{$pesanKonfirmasi}\n\n";

// Demo 4: Cek Existing Configuration
echo "4. CEK KONFIGURASI SAAT INI:\n";
echo "----------------------------\n";

try {
    // Check notification config
    $whatsappEnabled = config('notifications.whatsapp_enabled', false);
    $whatsappApiUrl = config('notifications.whatsapp_api_url', '');
    $whatsappToken = config('notifications.whatsapp_api_token', '');
    
    echo "WhatsApp Enabled: " . ($whatsappEnabled ? 'YES' : 'NO') . "\n";
    echo "API URL: " . ($whatsappApiUrl ?: 'NOT SET') . "\n";
    echo "API Token: " . ($whatsappToken ? 'SET' : 'NOT SET') . "\n";
    
    // Check if AbsensiNotification model exists
    $notificationCount = \App\Models\AbsensiNotification::count();
    echo "Notification Records: {$notificationCount}\n";
    
    // Check payment reminder config
    $reminderDays = config('notifications.types.payment_reminder.schedule', []);
    echo "Payment Reminder Days: " . implode(', ', $reminderDays) . "\n";
    
} catch (Exception $e) {
    echo "Error checking config: " . $e->getMessage() . "\n";
}

echo "\n=== LANGKAH AKTIVASI ===\n";
echo "1. Setup WhatsApp Business API\n";
echo "2. Update .env file dengan credentials\n";
echo "3. Set NOTIFICATION_WHATSAPP_ENABLED=true\n";
echo "4. Test kirim pesan melalui admin panel\n";
echo "5. Aktivasi auto-notification di settings\n";

echo "\n=== STATUS INTEGRATION ===\n";
echo "✅ Infrastructure: READY\n";
echo "✅ Models & Controllers: READY\n";
echo "✅ Templates: READY\n";
echo "❌ WhatsApp API: NEED SETUP\n";
echo "❌ Environment Config: NEED SETUP\n";

echo "\nIntegrasi siap diimplementasikan!\n";
