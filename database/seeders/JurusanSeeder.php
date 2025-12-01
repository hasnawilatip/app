<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all lembaga to create jurusan for each
        $lembagas = DB::table('lembaga')->where('status', 1)->get();

        $jurusanData = [
            // Untuk SMA/MA
            [
                'nama' => 'Ilmu Pengetahuan Alam',
                'kode' => 'IPA',
                'singkatan' => 'IPA',
                'jenjang' => 'SMA',
                'deskripsi' => 'Program studi yang fokus pada mata pelajaran sains seperti Matematika, Fisika, Kimia, dan Biologi'
            ],
            [
                'nama' => 'Ilmu Pengetahuan Sosial', 
                'kode' => 'IPS',
                'singkatan' => 'IPS',
                'jenjang' => 'SMA',
                'deskripsi' => 'Program studi yang fokus pada mata pelajaran sosial seperti Sejarah, Geografi, Ekonomi, dan Sosiologi'
            ],
            [
                'nama' => 'Bahasa dan Budaya',
                'kode' => 'BAHASA',
                'singkatan' => 'BAHASA',
                'jenjang' => 'SMA',
                'deskripsi' => 'Program studi yang fokus pada pembelajaran bahasa dan sastra'
            ],

            // Untuk SMK
            [
                'nama' => 'Administrasi Perkantoran',
                'kode' => 'AP',
                'singkatan' => 'AP',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari administrasi dan manajemen perkantoran'
            ],
            [
                'nama' => 'Akuntansi dan Keuangan',
                'kode' => 'AKL',
                'singkatan' => 'AKL',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari akuntansi dan pengelolaan keuangan'
            ],
            [
                'nama' => 'Pemasaran',
                'kode' => 'PM',
                'singkatan' => 'PM',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari strategi dan teknik pemasaran'
            ],
            [
                'nama' => 'Teknik Komputer dan Jaringan',
                'kode' => 'TKJ',
                'singkatan' => 'TKJ',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari teknologi komputer dan jaringan'
            ],
            [
                'nama' => 'Multimedia',
                'kode' => 'MM',
                'singkatan' => 'MM',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari desain grafis, video, dan multimedia'
            ],
            [
                'nama' => 'Otomotif',
                'kode' => 'OTO',
                'singkatan' => 'OTO',
                'jenjang' => 'SMK',
                'deskripsi' => 'Program keahlian yang mempelajari teknologi kendaraan bermotor'
            ],

            // Untuk MA (Madrasah Aliyah)
            [
                'nama' => 'Ilmu-ilmu Keagamaan',
                'kode' => 'KEAGAMAAN',
                'singkatan' => 'AGAMA',
                'jenjang' => 'MA',
                'deskripsi' => 'Program studi yang fokus pada ilmu-ilmu keagamaan Islam'
            ],
            [
                'nama' => 'Ilmu Pengetahuan Alam',
                'kode' => 'IPA_MA',
                'singkatan' => 'IPA',
                'jenjang' => 'MA',
                'deskripsi' => 'Program studi sains dengan pendekatan keislaman'
            ],
            [
                'nama' => 'Ilmu Pengetahuan Sosial',
                'kode' => 'IPS_MA',
                'singkatan' => 'IPS',
                'jenjang' => 'MA',
                'deskripsi' => 'Program studi sosial dengan pendekatan keislaman'
            ],
            [
                'nama' => 'Bahasa',
                'kode' => 'BAHASA_MA',
                'singkatan' => 'BAHASA',
                'jenjang' => 'MA',
                'deskripsi' => 'Program studi bahasa dengan pendekatan keislaman'
            ],

            // Umum untuk semua jenjang menengah
            [
                'nama' => 'Umum',
                'kode' => 'UMUM',
                'singkatan' => 'UMUM',
                'jenjang' => 'UMUM',
                'deskripsi' => 'Program umum untuk semua siswa'
            ]
        ];

        foreach ($lembagas as $lembaga) {
            // Determine relevant jurusan based on lembaga jenis
            $relevantJurusan = [];
            
            switch (strtoupper($lembaga->jenis)) {
                case 'SMA':
                    $relevantJurusan = array_filter($jurusanData, function($j) {
                        return in_array($j['jenjang'], ['SMA', 'UMUM']);
                    });
                    break;
                case 'SMK':
                    $relevantJurusan = array_filter($jurusanData, function($j) {
                        return in_array($j['jenjang'], ['SMK', 'UMUM']);
                    });
                    break;
                case 'MA':
                    $relevantJurusan = array_filter($jurusanData, function($j) {
                        return in_array($j['jenjang'], ['MA', 'UMUM']);
                    });
                    break;
                case 'MTS':
                case 'SMP':
                case 'MI':
                case 'SD':
                    $relevantJurusan = array_filter($jurusanData, function($j) {
                        return $j['jenjang'] === 'UMUM';
                    });
                    break;
                default:
                    $relevantJurusan = array_filter($jurusanData, function($j) {
                        return $j['jenjang'] === 'UMUM';
                    });
            }

            foreach ($relevantJurusan as $jurusan) {
                // Check if already exists
                $exists = DB::table('jurusan')
                    ->where('lembaga_id', $lembaga->id)
                    ->where('kode_jurusan', $jurusan['kode'])
                    ->exists();

                if (!$exists) {
                    DB::table('jurusan')->insert([
                        'nama_jurusan' => $jurusan['nama'],
                        'kode_jurusan' => $jurusan['kode'],
                        'deskripsi' => $jurusan['deskripsi'],
                        'kompetensi_keahlian' => $jurusan['deskripsi'],
                        'kapasitas_maksimal' => 30,
                        'status' => true,
                        'lembaga_id' => $lembaga->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        echo "✅ Jurusan seeded for " . count($lembagas) . " lembaga\n";
    }
}
