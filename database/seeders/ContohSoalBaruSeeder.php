<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SoalUjian;

class ContohSoalBaruSeeder extends Seeder
{
    public function run()
    {
        // Menambahkan soal baru ke ujian dengan ID 1 (Ujian Matematika)
        $soalBaru = [
            [
                'ujian_online_id' => 1,
                'pertanyaan' => 'Sebuah persegi panjang memiliki panjang 15 cm dan lebar 8 cm. Keliling persegi panjang tersebut adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['46 cm', '120 cm', '23 cm', '60 cm'],
                'jawaban_benar' => '0', // Index 0 = 46 cm
                'penjelasan' => 'Keliling persegi panjang = 2 × (panjang + lebar) = 2 × (15 + 8) = 2 × 23 = 46 cm',
                'bobot_nilai' => 5.00,
                'urutan' => 4,
                'status' => true
            ],
            [
                'ujian_online_id' => 1,
                'pertanyaan' => 'Jika suatu bilangan dibagi 4 hasilnya 12, maka bilangan tersebut adalah...',
                'tipe_soal' => 'isian_singkat',
                'pilihan_jawaban' => null,
                'jawaban_benar' => '48',
                'penjelasan' => 'Bilangan ÷ 4 = 12, maka bilangan = 12 × 4 = 48',
                'bobot_nilai' => 3.00,
                'urutan' => 5,
                'status' => true
            ],
            [
                'ujian_online_id' => 1,
                'pertanyaan' => 'Pernyataan "Segitiga memiliki 3 sisi dan 3 sudut" adalah benar.',
                'tipe_soal' => 'benar_salah',
                'pilihan_jawaban' => ['Benar', 'Salah'],
                'jawaban_benar' => '0', // Index 0 = Benar
                'penjelasan' => 'Segitiga adalah bangun datar yang memiliki 3 sisi dan 3 sudut, jadi pernyataan ini benar.',
                'bobot_nilai' => 2.00,
                'urutan' => 6,
                'status' => true
            ]
        ];

        foreach ($soalBaru as $soal) {
            SoalUjian::create($soal);
        }

        $this->command->info('3 soal baru berhasil ditambahkan ke ujian Matematika!');
    }
}
