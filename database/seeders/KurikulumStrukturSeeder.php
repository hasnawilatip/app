<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KurikulumStruktur;
use App\Models\Jenjang;
use App\Models\MataPelajaran;

class KurikulumStrukturSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Creating kurikulum struktur...');

        // Get jenjang data
        $jenjangs = Jenjang::all()->keyBy('kode');
        $mataPelajarans = MataPelajaran::all()->keyBy('kode');

        if ($jenjangs->isEmpty() || $mataPelajarans->isEmpty()) {
            $this->command->warn('Jenjang or MataPelajaran data not found. Please run JenjangSeeder and MataPelajaranSeeder first.');
            return;
        }

        // Clear existing data
        KurikulumStruktur::truncate();

        // Kurikulum structure for MI (Kelas 1-6)
        if ($jenjangs->has('MI')) {
            $this->createMIKurikulum($jenjangs['MI'], $mataPelajarans);
        }

        // Kurikulum structure for MTS (Kelas 7-9)
        if ($jenjangs->has('MTS')) {
            $this->createMTSKurikulum($jenjangs['MTS'], $mataPelajarans);
        }

        // Kurikulum structure for MA (Kelas 10-12)
        if ($jenjangs->has('MA')) {
            $this->createMAKurikulum($jenjangs['MA'], $mataPelajarans);
        }

        $this->command->info('Kurikulum struktur created successfully!');
    }

    private function createMIKurikulum($jenjang, $mataPelajarans)
    {
        $this->command->info('Creating MI kurikulum struktur...');

        // Mata pelajaran untuk MI dengan distribusi jam per tingkat
        $kurikulumMI = [
            // Kelas 1
            1 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 7, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
            ],
            // Kelas 2
            2 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 7, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
            ],
            // Kelas 3
            3 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 6, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => false],
            ],
            // Kelas 4
            4 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 6, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => false],
            ],
            // Kelas 5
            5 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 6, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => false],
            ],
            // Kelas 6
            6 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 6, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 5, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PBO' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => false],
            ],
        ];

        $this->createKurikulumForJenjang($jenjang->id, $kurikulumMI, $mataPelajarans);
    }

    private function createMTSKurikulum($jenjang, $mataPelajarans)
    {
        $this->command->info('Creating MTS kurikulum struktur...');

        // Mata pelajaran untuk MTS dengan distribusi jam per tingkat
        $kurikulumMTS = [
            // Kelas 7
            7 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
            ],
            // Kelas 8
            8 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
            ],
            // Kelas 9
            9 => [
                'AQ' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPA' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'IPS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
            ],
        ];

        $this->createKurikulumForJenjang($jenjang->id, $kurikulumMTS, $mataPelajarans);
    }

    private function createMAKurikulum($jenjang, $mataPelajarans)
    {
        $this->command->info('Creating MA kurikulum struktur...');

        // Mata pelajaran untuk MA dengan distribusi jam per tingkat
        $kurikulumMA = [
            // Kelas 10
            10 => [
                'AQ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'SEJ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKWU' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                // Peminatan IPA
                'FIS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
                'KIM' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
                'BIO' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
                // Peminatan IPS
                'GEO' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
                'EKO' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
                'SOS' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => false],
            ],
            // Kelas 11
            11 => [
                'AQ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'SEJ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKWU' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                // Peminatan IPA
                'FIS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'KIM' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'BIO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                // Peminatan IPS
                'GEO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'EKO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'SOS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
            ],
            // Kelas 12
            12 => [
                'AQ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKN' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BIN' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'MTK' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => true],
                'SEJ' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'BING' => ['jam' => 3, 'semester' => 'Kedua', 'wajib' => true],
                'SBK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PJOK' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                'PKWU' => ['jam' => 2, 'semester' => 'Kedua', 'wajib' => true],
                // Peminatan IPA
                'FIS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'KIM' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'BIO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                // Peminatan IPS
                'GEO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'EKO' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
                'SOS' => ['jam' => 4, 'semester' => 'Kedua', 'wajib' => false],
            ],
        ];

        $this->createKurikulumForJenjang($jenjang->id, $kurikulumMA, $mataPelajarans);
    }

    private function createKurikulumForJenjang($jenjangId, $kurikulum, $mataPelajarans)
    {
        $created = 0;
        $skipped = 0;

        foreach ($kurikulum as $tingkat => $subjects) {
            foreach ($subjects as $kode => $config) {
                if (!$mataPelajarans->has($kode)) {
                    $this->command->warn("Mata pelajaran dengan kode '{$kode}' tidak ditemukan");
                    $skipped++;
                    continue;
                }

                $mataPelajaran = $mataPelajarans[$kode];

                // Check if already exists
                if (KurikulumStruktur::existsInKurikulum($jenjangId, $mataPelajaran->id, $tingkat)) {
                    $skipped++;
                    continue;
                }

                KurikulumStruktur::create([
                    'jenjang_id' => $jenjangId,
                    'mata_pelajaran_id' => $mataPelajaran->id,
                    'tingkat_kelas' => $tingkat,
                    'jam_per_minggu' => $config['jam'],
                    'semester' => $config['semester'],
                    'is_wajib' => $config['wajib'],
                    'is_active' => true,
                ]);

                $created++;
            }
        }

        $this->command->info("Created: {$created}, Skipped: {$skipped}");
    }
}
