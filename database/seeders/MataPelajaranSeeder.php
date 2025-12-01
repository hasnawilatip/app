<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;
use App\Models\Jenjang;

class MataPelajaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all lembaga to create mata pelajaran for each
        $lembagas = \DB::table('lembaga')->where('status', 'aktif')->get();

        // Get jenjang data
        $jenjangMI = Jenjang::where('kode', 'MI')->first();
        $jenjangMTS = Jenjang::where('kode', 'MTS')->first();
        $jenjangMA = Jenjang::where('kode', 'MA')->first();

        // Mata Pelajaran untuk semua jenjang (Kelompok A - Wajib)
        $mataPelajaranWajib = [
            [
                'nama' => 'Pendidikan Agama Islam',
                'kode' => 'PAI',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Pendidikan Agama Islam dan Budi Pekerti'
            ],
            [
                'nama' => 'Bahasa Indonesia',
                'kode' => 'BIND',
                'kategori' => 'Umum',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Bahasa Indonesia untuk komunikasi dan literasi'
            ],
            [
                'nama' => 'Matematika',
                'kode' => 'MTK',
                'kategori' => 'Umum',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Matematika dasar dan lanjutan'
            ],
            [
                'nama' => 'Ilmu Pengetahuan Alam',
                'kode' => 'IPA',
                'kategori' => 'Umum',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Ilmu Pengetahuan Alam terpadu'
            ],
            [
                'nama' => 'Ilmu Pengetahuan Sosial',
                'kode' => 'IPS',
                'kategori' => 'Umum',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Ilmu Pengetahuan Sosial terpadu'
            ],
            [
                'nama' => 'Bahasa Inggris',
                'kode' => 'BING',
                'kategori' => 'Umum',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Bahasa Inggris untuk komunikasi'
            ]
        ];

        // Mata Pelajaran Kelompok B (Wajib)
        $mataPelajaranKelompokB = [
            [
                'nama' => 'Pendidikan Pancasila dan Kewarganegaraan',
                'kode' => 'PPKN',
                'kategori' => 'Umum',
                'kelompok' => 'B',
                'is_wajib' => true,
                'deskripsi' => 'Pendidikan Pancasila dan Kewarganegaraan'
            ],
            [
                'nama' => 'Pendidikan Jasmani dan Kesehatan',
                'kode' => 'PJOK',
                'kategori' => 'Umum',
                'kelompok' => 'B',
                'is_wajib' => true,
                'deskripsi' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan'
            ],
            [
                'nama' => 'Seni Budaya',
                'kode' => 'SB',
                'kategori' => 'Umum',
                'kelompok' => 'B',
                'is_wajib' => true,
                'deskripsi' => 'Seni Budaya dan Keterampilan'
            ]
        ];

        // Mata Pelajaran khusus MI
        $mataPelajaranMI = [
            [
                'nama' => 'Akidah Akhlak',
                'kode' => 'AA',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Akidah Akhlak untuk MI'
            ],
            [
                'nama' => 'Quran Hadits',
                'kode' => 'QH',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Quran Hadits untuk MI'
            ],
            [
                'nama' => 'Fiqih',
                'kode' => 'FQH',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Fiqih untuk MI'
            ],
            [
                'nama' => 'Sejarah Kebudayaan Islam',
                'kode' => 'SKI',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Sejarah Kebudayaan Islam untuk MI'
            ],
            [
                'nama' => 'Bahasa Arab',
                'kode' => 'BA',
                'kategori' => 'Agama',
                'kelompok' => 'A',
                'is_wajib' => true,
                'deskripsi' => 'Bahasa Arab untuk MI'
            ]
        ];

        // Mata Pelajaran khusus MA (Peminatan)
        $mataPelajaranMA = [
            // Peminatan IPA
            [
                'nama' => 'Fisika',
                'kode' => 'FIS',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Fisika untuk peminatan IPA'
            ],
            [
                'nama' => 'Kimia',
                'kode' => 'KIM',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Kimia untuk peminatan IPA'
            ],
            [
                'nama' => 'Biologi',
                'kode' => 'BIO',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Biologi untuk peminatan IPA'
            ],
            // Peminatan IPS
            [
                'nama' => 'Geografi',
                'kode' => 'GEO',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Geografi untuk peminatan IPS'
            ],
            [
                'nama' => 'Sejarah',
                'kode' => 'SEJ',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Sejarah untuk peminatan IPS'
            ],
            [
                'nama' => 'Ekonomi',
                'kode' => 'EKO',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Ekonomi untuk peminatan IPS'
            ],
            [
                'nama' => 'Sosiologi',
                'kode' => 'SOS',
                'kategori' => 'Peminatan',
                'kelompok' => 'C',
                'is_wajib' => false,
                'deskripsi' => 'Sosiologi untuk peminatan IPS'
            ]
        ];

        // Create mata pelajaran and attach to jenjang
        $this->createMataPelajaranWithJenjang($mataPelajaranWajib, [$jenjangMI, $jenjangMTS, $jenjangMA]);
        $this->createMataPelajaranWithJenjang($mataPelajaranKelompokB, [$jenjangMI, $jenjangMTS, $jenjangMA]);
        $this->createMataPelajaranWithJenjang($mataPelajaranMI, [$jenjangMI]);
        $this->createMataPelajaranWithJenjang($mataPelajaranMA, [$jenjangMA]);
    }

    private function createMataPelajaranWithJenjang($mataPelajaranData, $jenjangs)
    {
        foreach ($mataPelajaranData as $data) {
            $mataPelajaran = MataPelajaran::updateOrCreate(
                ['kode' => $data['kode']],
                $data
            );

            foreach ($jenjangs as $jenjang) {
                if ($jenjang) {
                    // Define tingkat kelas dan jam per minggu berdasarkan jenjang
                    $tingkatKelas = $jenjang->tingkat_kelas;
                    $jamPerMinggu = $this->getJamPerMinggu($data['kode'], $jenjang->kode);
                    
                    $mataPelajaran->jenjang()->syncWithoutDetaching([
                        $jenjang->id => [
                            'tingkat_kelas' => json_encode($tingkatKelas),
                            'jam_per_minggu' => $jamPerMinggu,
                            'is_wajib' => $data['is_wajib'],
                            'semester' => 'Kedua'
                        ]
                    ]);
                }
            }
        }
    }

    private function getJamPerMinggu($kodeMapel, $kodeJenjang)
    {
        // Mapping jam per minggu berdasarkan mata pelajaran dan jenjang
        $jamMapping = [
            'MI' => [
                'PAI' => 4, 'BIND' => 6, 'MTK' => 6, 'IPA' => 4, 'IPS' => 3,
                'BING' => 2, 'PPKN' => 2, 'PJOK' => 3, 'SB' => 2,
                'AA' => 2, 'QH' => 2, 'FQH' => 2, 'SKI' => 2, 'BA' => 2
            ],
            'MTS' => [
                'PAI' => 3, 'BIND' => 4, 'MTK' => 4, 'IPA' => 4, 'IPS' => 4,
                'BING' => 3, 'PPKN' => 3, 'PJOK' => 3, 'SB' => 3,
                'AA' => 2, 'QH' => 2, 'FQH' => 2, 'SKI' => 2, 'BA' => 3
            ],
            'MA' => [
                'PAI' => 3, 'BIND' => 4, 'MTK' => 4, 'IPA' => 3, 'IPS' => 3,
                'BING' => 3, 'PPKN' => 2, 'PJOK' => 2, 'SB' => 2,
                'FIS' => 4, 'KIM' => 4, 'BIO' => 4, 'GEO' => 4, 'SEJ' => 4,
                'EKO' => 4, 'SOS' => 4
            ]
        ];

        return $jamMapping[$kodeJenjang][$kodeMapel] ?? 2;
    }
}
