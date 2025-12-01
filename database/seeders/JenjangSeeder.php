<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jenjang;

class JenjangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jenjangData = [
            [
                'nama' => 'MI',
                'nama_lengkap' => 'Madrasah Ibtidaiyah',
                'tingkat_awal' => 1,
                'tingkat_akhir' => 6,
                'has_jurusan' => false,
                'has_ujian_nasional' => false,
                'kode' => 'MI',
                'deskripsi' => 'Madrasah Ibtidaiyah setara dengan Sekolah Dasar (SD)',
                'is_active' => true
            ],
            [
                'nama' => 'MTS',
                'nama_lengkap' => 'Madrasah Tsanawiyah',
                'tingkat_awal' => 7,
                'tingkat_akhir' => 9,
                'has_jurusan' => false,
                'has_ujian_nasional' => true,
                'kode' => 'MTS',
                'deskripsi' => 'Madrasah Tsanawiyah setara dengan Sekolah Menengah Pertama (SMP)',
                'is_active' => true
            ],
            [
                'nama' => 'MA',
                'nama_lengkap' => 'Madrasah Aliyah',
                'tingkat_awal' => 10,
                'tingkat_akhir' => 12,
                'has_jurusan' => true,
                'has_ujian_nasional' => true,
                'kode' => 'MA',
                'deskripsi' => 'Madrasah Aliyah setara dengan Sekolah Menengah Atas (SMA)',
                'is_active' => true
            ]
        ];

        foreach ($jenjangData as $data) {
            Jenjang::updateOrCreate(
                ['kode' => $data['kode']],
                $data
            );
        }
    }
}
