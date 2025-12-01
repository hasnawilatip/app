<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create absensi table if not exists
        DB::statement("
            CREATE TABLE IF NOT EXISTS `absensi` (
                `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                `siswa_id` bigint(20) unsigned NOT NULL,
                `tanggal` date NOT NULL,
                `status` enum('hadir','tidak_hadir','sakit','izin') NOT NULL DEFAULT 'tidak_hadir',
                `jam_masuk` time DEFAULT NULL,
                `jam_keluar` time DEFAULT NULL,
                `keterangan` text DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `absensi_siswa_id_foreign` (`siswa_id`),
                KEY `absensi_tanggal_index` (`tanggal`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Clear existing data
        DB::table('absensi')->truncate();

        // Get all active students
        $students = DB::table('siswas')->where('status_aktif', true)->get();
        
        if ($students->count() == 0) {
            $this->command->info('No active students found. Skipping attendance seeding.');
            return;
        }

        $this->command->info('Seeding attendance data for ' . $students->count() . ' students...');

        // Create attendance records for the past 30 days
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'tidak_hadir', 'sakit', 'izin'];
        $attendanceData = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            
            // Skip weekends (Saturday = 6, Sunday = 0)
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;
            if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                continue;
            }

            foreach ($students as $student) {
                // 85% chance of having an attendance record
                if (rand(1, 100) <= 85) {
                    $status = $statuses[array_rand($statuses)];
                    
                    $jamMasuk = null;
                    $jamKeluar = null;
                    $keterangan = null;

                    if ($status == 'hadir') {
                        $jamMasuk = '07:' . str_pad(rand(0, 30), 2, '0', STR_PAD_LEFT) . ':00';
                        $jamKeluar = '12:' . str_pad(rand(0, 30), 2, '0', STR_PAD_LEFT) . ':00';
                    } elseif ($status == 'sakit') {
                        $keterangan = collect(['Demam', 'Flu', 'Sakit perut', 'Batuk pilek', 'Pusing'])->random();
                    } elseif ($status == 'izin') {
                        $keterangan = collect(['Keperluan keluarga', 'Acara keluarga', 'Ke dokter', 'Urusan penting'])->random();
                    } elseif ($status == 'tidak_hadir') {
                        $keterangan = collect(['Tanpa keterangan', 'Terlambat bangun', 'Lupa'])->random();
                    }

                    $attendanceData[] = [
                        'siswa_id' => $student->id,
                        'tanggal' => $date,
                        'status' => $status,
                        'jam_masuk' => $jamMasuk,
                        'jam_keluar' => $jamKeluar,
                        'keterangan' => $keterangan,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }
            }
        }

        // Insert in chunks
        $chunks = array_chunk($attendanceData, 100);
        foreach ($chunks as $chunk) {
            DB::table('absensi')->insert($chunk);
        }

        $this->command->info('Successfully seeded ' . count($attendanceData) . ' attendance records.');
        
        // Show summary statistics
        $totalHadir = DB::table('absensi')->where('status', 'hadir')->count();
        $totalSakit = DB::table('absensi')->where('status', 'sakit')->count();
        $totalIzin = DB::table('absensi')->where('status', 'izin')->count();
        $totalTidakHadir = DB::table('absensi')->where('status', 'tidak_hadir')->count();
        
        $this->command->info("Summary:");
        $this->command->info("- Hadir: $totalHadir");
        $this->command->info("- Sakit: $totalSakit");
        $this->command->info("- Izin: $totalIzin");
        $this->command->info("- Tidak Hadir: $totalTidakHadir");
    }
}
