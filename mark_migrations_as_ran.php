<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== MARKING EXISTING MIGRATIONS AS RAN ===\n\n";

// All migrations that correspond to existing tables
$migrationsToMark = [
    '2025_08_18_000002_create_absensi_sessions_table',
    '2025_08_18_000003_create_biaya_table',
    '2025_08_18_000004_create_buku_induk_table',  // Note: conflict with existing buku_induk
    '2025_08_18_000005_create_configurations_table',
    '2025_08_18_000006_create_error_logs_table',
    '2025_08_18_000007_create_failed_jobs_table',
    '2025_08_18_000008_create_gate_attendance_records_table',
    '2025_08_18_000009_create_gate_attendance_sessions_table',
    '2025_08_18_000010_create_guru_table',
    '2025_08_18_000011_create_jadwal_pelajarans_table',
    '2025_08_18_000012_create_jenis_biayas_table',
    '2025_08_18_000013_create_jenjang_table',
    '2025_08_18_000014_create_jurusan_table',
    '2025_08_18_000015_create_kelas_table',
    '2025_08_18_000016_create_lembaga_table',
    '2025_08_18_000017_create_mata_pelajarans_table',
    '2025_08_18_000019_create_nilai_table',
    '2025_08_18_000020_create_password_resets_table',
    '2025_08_18_000021_create_pembayarans_table',
    '2025_08_18_000022_create_penerimaan_siswa_barus_table',
    '2025_08_18_000024_create_personal_qr_codes_table',
    '2025_08_18_000025_create_prestasis_table',
    '2025_08_18_000026_create_ruangans_table',
    '2025_08_18_000027_create_semesters_table',
    '2025_08_18_000028_create_sessions_table',
    '2025_08_18_000029_create_siswa_table',
    '2025_08_18_000030_create_spp_table',
    '2025_08_18_000031_create_staf_table',
    '2025_08_18_000032_create_tagihans_table',
    '2025_08_18_000033_create_tagihan_details_table',
    '2025_08_18_000034_create_tahun_ajaran_table',
    '2025_08_18_000035_create_users_table',
    '2025_08_18_000036_create_user_roles_table',
    '2025_08_18_000037_create_wali_murids_table',
    '2025_08_18_000038_create_wali_murid_siswa_table',
    '2025_08_18_000039_create_yayasan_table',
    '2025_08_18_123058_create_mutasi_masuk_table',
];

try {
    $currentBatch = \DB::table('migrations')->max('batch') + 1;
    
    foreach ($migrationsToMark as $migration) {
        // Check if migration is already recorded
        $exists = \DB::table('migrations')->where('migration', $migration)->exists();
        
        if (!$exists) {
            \DB::table('migrations')->insert([
                'migration' => $migration,
                'batch' => $currentBatch
            ]);
            echo "✅ Marked as ran: {$migration}\n";
        } else {
            echo "⏭️  Already ran: {$migration}\n";
        }
    }
    
    echo "\n=== COMPLETED ===\n";
    echo "Marked " . count($migrationsToMark) . " migrations as ran.\n";
    echo "New batch number: {$currentBatch}\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
