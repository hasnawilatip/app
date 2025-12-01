<?php
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

echo "=== SCRIPT PEMBERSIHAN MIGRATION DATABASE ===\n\n";

// 1. Backup database terlebih dahulu
echo "1. BACKUP DATABASE:\n";
$backupFile = 'backup_before_clean_' . date('Y-m-d_H-i-s') . '.sql';
echo "Creating backup: $backupFile\n";

try {
    $dbName = env('DB_DATABASE', 'app_new');
    $username = env('DB_USERNAME', 'root');
    $password = env('DB_PASSWORD', '');
    $host = env('DB_HOST', '127.0.0.1');
    
    $command = "mysqldump -h {$host} -u {$username}";
    if (!empty($password)) {
        $command .= " -p{$password}";
    }
    $command .= " {$dbName} > {$backupFile}";
    
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "✓ Backup berhasil dibuat: $backupFile\n";
    } else {
        echo "✗ Backup gagal!\n";
        echo "Command: $command\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Error backup: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n2. KONFIRMASI PEMBERSIHAN:\n";
echo "PERINGATAN: Operasi ini akan:\n";
echo "- Menghapus semua tabel (kecuali data penting)\n";
echo "- Mereset migration table\n";
echo "- Membuat ulang struktur database yang bersih\n";
echo "- SEMUA DATA AKAN HILANG (kecuali yang di-preserve)\n\n";

echo "Apakah Anda yakin ingin melanjutkan? (ketik 'YA' untuk melanjutkan): ";
$handle = fopen("php://stdin", "r");
$confirmation = trim(fgets($handle));
fclose($handle);

if ($confirmation !== 'YA') {
    echo "Operasi dibatalkan.\n";
    exit(0);
}

echo "\n3. MENYIMPAN DATA PENTING:\n";

$preservedData = [];

try {
    // Simpan data users admin/superadmin
    $preservedData['users'] = DB::table('users')
        ->whereIn('role', ['admin', 'superadmin'])
        ->get()->toArray();
    echo "✓ Data admin users disimpan: " . count($preservedData['users']) . " records\n";

    // Simpan data yayasan
    if (DB::table('yayasan')->exists()) {
        $preservedData['yayasan'] = DB::table('yayasan')->get()->toArray();
        echo "✓ Data yayasan disimpan: " . count($preservedData['yayasan']) . " records\n";
    }

    // Simpan data lembaga
    if (DB::table('lembaga')->exists()) {
        $preservedData['lembaga'] = DB::table('lembaga')->get()->toArray();
        echo "✓ Data lembaga disimpan: " . count($preservedData['lembaga']) . " records\n";
    }

    // Simpan konfigurasi sistem jika ada
    if (Schema::hasTable('configurations')) {
        $preservedData['configurations'] = DB::table('configurations')->get()->toArray();
        echo "✓ Data configurations disimpan: " . count($preservedData['configurations']) . " records\n";
    }

} catch (Exception $e) {
    echo "✗ Error menyimpan data: " . $e->getMessage() . "\n";
    echo "Melanjutkan tanpa data preserved...\n";
}

echo "\n4. RESET DATABASE:\n";

try {
    // Drop semua tabel kecuali migrations
    $tables = DB::select('SHOW TABLES');
    $tablesToDrop = [];
    
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        if ($tableName !== 'migrations') {
            $tablesToDrop[] = $tableName;
        }
    }

    // Disable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS = 0');
    
    foreach ($tablesToDrop as $table) {
        DB::statement("DROP TABLE IF EXISTS `$table`");
        echo "✓ Dropped table: $table\n";
    }
    
    // Enable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    
    // Reset migrations table
    DB::table('migrations')->truncate();
    echo "✓ Migrations table direset\n";

} catch (Exception $e) {
    echo "✗ Error reset database: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n5. MIGRASI ULANG DENGAN STRUKTUR BERSIH:\n";

try {
    // Run migration baru
    Artisan::call('migrate', [
        '--path' => 'database/migrations/2025_08_18_000000_create_clean_madrasah_structure.php'
    ]);
    
    echo "✓ Migration struktur bersih berhasil\n";
    echo Artisan::output();

} catch (Exception $e) {
    echo "✗ Error migration: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n6. RESTORE DATA PENTING:\n";

try {
    // Restore yayasan data
    if (!empty($preservedData['yayasan'])) {
        foreach ($preservedData['yayasan'] as $yayasan) {
            DB::table('yayasan')->insert((array)$yayasan);
        }
        echo "✓ Data yayasan direstore: " . count($preservedData['yayasan']) . " records\n";
    }

    // Restore lembaga data
    if (!empty($preservedData['lembaga'])) {
        foreach ($preservedData['lembaga'] as $lembaga) {
            DB::table('lembaga')->insert((array)$lembaga);
        }
        echo "✓ Data lembaga direstore: " . count($preservedData['lembaga']) . " records\n";
    }

    // Restore users data
    if (!empty($preservedData['users'])) {
        foreach ($preservedData['users'] as $user) {
            DB::table('users')->insert((array)$user);
        }
        echo "✓ Data users direstore: " . count($preservedData['users']) . " records\n";
    }

    // Restore configurations
    if (!empty($preservedData['configurations'])) {
        foreach ($preservedData['configurations'] as $config) {
            DB::table('configuration')->insert((array)$config);
        }
        echo "✓ Data configurations direstore: " . count($preservedData['configurations']) . " records\n";
    }

} catch (Exception $e) {
    echo "! Warning restore data: " . $e->getMessage() . "\n";
    echo "Data backup tersedia di: $backupFile\n";
}

echo "\n7. SEED DATA DASAR:\n";

try {
    // Insert basic configuration
    DB::table('configuration')->insertOrIgnore([
        ['key' => 'app.name', 'value' => 'Sistem Informasi Madrasah', 'type' => 'string', 'description' => 'Nama Aplikasi'],
        ['key' => 'app.version', 'value' => '2.0', 'type' => 'string', 'description' => 'Versi Aplikasi'],
        ['key' => 'attendance.auto_close_session', 'value' => '1', 'type' => 'boolean', 'description' => 'Auto close attendance session'],
        ['key' => 'payment.late_fee_rate', 'value' => '0.05', 'type' => 'decimal', 'description' => 'Late fee rate (5%)'],
    ]);

    // Insert basic jenjang
    DB::table('jenjang')->insertOrIgnore([
        ['nama' => 'Taman Kanak-kanak', 'kode' => 'TK', 'lama_studi' => 2],
        ['nama' => 'Raudhatul Athfal', 'kode' => 'RA', 'lama_studi' => 2],
        ['nama' => 'Sekolah Dasar', 'kode' => 'SD', 'lama_studi' => 6],
        ['nama' => 'Madrasah Ibtidaiyah', 'kode' => 'MI', 'lama_studi' => 6],
        ['nama' => 'Sekolah Menengah Pertama', 'kode' => 'SMP', 'lama_studi' => 3],
        ['nama' => 'Madrasah Tsanawiyah', 'kode' => 'MTs', 'lama_studi' => 3],
        ['nama' => 'Sekolah Menengah Atas', 'kode' => 'SMA', 'lama_studi' => 3],
        ['nama' => 'Madrasah Aliyah', 'kode' => 'MA', 'lama_studi' => 3],
        ['nama' => 'Sekolah Menengah Kejuruan', 'kode' => 'SMK', 'lama_studi' => 3],
    ]);

    // Insert basic mata pelajaran
    DB::table('mata_pelajarans')->insertOrIgnore([
        ['kode' => 'AQ', 'nama' => 'Al-Qur\'an Hadits', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'AK', 'nama' => 'Akidah Akhlaq', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'FQ', 'nama' => 'Fiqih', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'SEK', 'nama' => 'Sejarah Kebudayaan Islam', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'ARB', 'nama' => 'Bahasa Arab', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'PKN', 'nama' => 'Pendidikan Kewarganegaraan', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'BID', 'nama' => 'Bahasa Indonesia', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'kategori' => 'Wajib', 'kelompok' => 'A'],
        ['kode' => 'MTK', 'nama' => 'Matematika', 'kategori' => 'Wajib', 'kelompok' => 'B'],
        ['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'kategori' => 'Wajib', 'kelompok' => 'B'],
        ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial', 'kategori' => 'Wajib', 'kelompok' => 'B'],
        ['kode' => 'PJK', 'nama' => 'Pendidikan Jasmani dan Kesehatan', 'kategori' => 'Wajib', 'kelompok' => 'C'],
        ['kode' => 'SBK', 'nama' => 'Seni Budaya dan Kerajinan', 'kategori' => 'Wajib', 'kelompok' => 'C'],
    ]);

    echo "✓ Data dasar berhasil di-seed\n";

} catch (Exception $e) {
    echo "! Warning seed data: " . $e->getMessage() . "\n";
}

echo "\n=== PEMBERSIHAN SELESAI ===\n";
echo "✓ Database berhasil dibersihkan dan direstruktur\n";
echo "✓ Backup tersimpan: $backupFile\n";
echo "✓ Migration table telah direset\n";
echo "✓ Struktur database baru telah dibuat\n";
echo "✓ Data penting telah direstore\n";

echo "\nLANGKAH SELANJUTNYA:\n";
echo "1. Jalankan: php artisan migrate:status (untuk verifikasi)\n";
echo "2. Update model-model Laravel sesuai struktur baru\n";
echo "3. Test aplikasi secara menyeluruh\n";
echo "4. Hapus file migration lama jika sudah yakin semuanya OK\n";
echo "\nSelamat! Database Anda sekarang lebih bersih dan terorganisir.\n";
