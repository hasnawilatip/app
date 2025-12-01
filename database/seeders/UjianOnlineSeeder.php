<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UjianOnline;
use App\Models\SoalUjian;
use App\Models\Lembaga;
use App\Models\Kelas;

class UjianOnlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lembaga = Lembaga::first();
        if (!$lembaga) {
            return;
        }

        // Create sample ujian online
        $ujian1 = UjianOnline::create([
            'lembaga_id' => $lembaga->id,
            'judul' => 'Ujian Matematika Semester 1',
            'deskripsi' => 'Ujian evaluasi pembelajaran matematika untuk semester 1',
            'tanggal_mulai' => now()->addDays(1),
            'tanggal_selesai' => now()->addDays(3),
            'durasi_menit' => 90,
            'total_soal' => 20,
            'nilai_minimum' => 70.00,
            'status' => 'draft',
            'kelas_yang_diizinkan' => ['VII-A', 'VII-B'],
            'acak_soal' => true,
            'tampilkan_hasil_langsung' => true,
            'instruksi' => 'Bacalah soal dengan teliti sebelum menjawab. Waktu ujian adalah 90 menit.'
        ]);

        $ujian2 = UjianOnline::create([
            'lembaga_id' => $lembaga->id,
            'judul' => 'Ujian Bahasa Indonesia Mid Semester',
            'deskripsi' => 'Ujian tengah semester mata pelajaran Bahasa Indonesia',
            'tanggal_mulai' => now()->addDays(2),
            'tanggal_selesai' => now()->addDays(4),
            'durasi_menit' => 120,
            'total_soal' => 25,
            'nilai_minimum' => 75.00,
            'status' => 'aktif',
            'kelas_yang_diizinkan' => ['VIII-A', 'VIII-B'],
            'acak_soal' => false,
            'tampilkan_hasil_langsung' => false,
            'instruksi' => 'Kerjakan soal dengan baik dan benar. Periksa kembali jawaban sebelum mengumpulkan.'
        ]);

        $ujian3 = UjianOnline::create([
            'lembaga_id' => $lembaga->id,
            'judul' => 'Ujian Praktik IPA',
            'deskripsi' => 'Ujian praktikum mata pelajaran IPA',
            'tanggal_mulai' => now()->subDays(1),
            'tanggal_selesai' => now()->addDays(1),
            'durasi_menit' => 60,
            'total_soal' => 15,
            'nilai_minimum' => 65.00,
            'status' => 'aktif',
            'kelas_yang_diizinkan' => ['IX-A'],
            'acak_soal' => true,
            'tampilkan_hasil_langsung' => true,
            'instruksi' => 'Perhatikan gambar dan diagram yang disediakan untuk menjawab soal.'
        ]);

        // Create sample soal for ujian1 (Matematika)
        $soalMatematika = [
            [
                'pertanyaan' => 'Hasil dari 15 + 25 × 2 adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['65', '55', '80', '45'],
                'jawaban_benar' => '0', // Index 0 = 65
                'penjelasan' => 'Sesuai aturan operasi hitung: 25 × 2 = 50, kemudian 15 + 50 = 65',
                'bobot_nilai' => 5.00,
                'urutan' => 1
            ],
            [
                'pertanyaan' => 'Jika x = 5, maka nilai dari 3x + 7 adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['20', '22', '18', '25'],
                'jawaban_benar' => '1', // Index 1 = 22
                'penjelasan' => '3x + 7 = 3(5) + 7 = 15 + 7 = 22',
                'bobot_nilai' => 5.00,
                'urutan' => 2
            ],
            [
                'pertanyaan' => 'Luas segitiga dengan alas 12 cm dan tinggi 8 cm adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['48 cm²', '96 cm²', '24 cm²', '60 cm²'],
                'jawaban_benar' => '0', // Index 0 = 48 cm²
                'penjelasan' => 'Luas segitiga = ½ × alas × tinggi = ½ × 12 × 8 = 48 cm²',
                'bobot_nilai' => 5.00,
                'urutan' => 3
            ]
        ];

        foreach ($soalMatematika as $soal) {
            SoalUjian::create(array_merge($soal, ['ujian_online_id' => $ujian1->id]));
        }

        // Create sample soal for ujian2 (Bahasa Indonesia)
        $soalBahasa = [
            [
                'pertanyaan' => 'Kata yang bersinonim dengan "rajin" adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['malas', 'giat', 'lambat', 'lelah'],
                'jawaban_benar' => '1', // Index 1 = giat
                'penjelasan' => 'Rajin memiliki makna yang sama dengan giat, yaitu tekun dalam bekerja.',
                'bobot_nilai' => 4.00,
                'urutan' => 1
            ],
            [
                'pertanyaan' => 'Manakah kalimat yang menggunakan kata baku?',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['Saya akan pergi ke rumah nenek', 'Saya mau pergi ke rumah nenek', 'Saya hendak pergi kerumah nenek', 'Saya bakal pergi ke rumah nenek'],
                'jawaban_benar' => '0', // Index 0
                'penjelasan' => 'Kalimat "Saya akan pergi ke rumah nenek" menggunakan kata baku "akan" dan penulisan yang benar.',
                'bobot_nilai' => 4.00,
                'urutan' => 2
            ]
        ];

        foreach ($soalBahasa as $soal) {
            SoalUjian::create(array_merge($soal, ['ujian_online_id' => $ujian2->id]));
        }

        // Create sample soal for ujian3 (IPA)
        $soalIPA = [
            [
                'pertanyaan' => 'Proses fotosintesis terjadi pada bagian tumbuhan yang disebut...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['akar', 'batang', 'daun', 'bunga'],
                'jawaban_benar' => '2', // Index 2 = daun
                'penjelasan' => 'Fotosintesis terjadi di daun karena mengandung klorofil yang dapat menangkap cahaya matahari.',
                'bobot_nilai' => 6.67,
                'urutan' => 1
            ],
            [
                'pertanyaan' => 'Satuan SI untuk massa adalah...',
                'tipe_soal' => 'pilihan_ganda',
                'pilihan_jawaban' => ['gram', 'kilogram', 'newton', 'joule'],
                'jawaban_benar' => '1', // Index 1 = kilogram
                'penjelasan' => 'Kilogram (kg) adalah satuan SI (Sistem Internasional) untuk massa.',
                'bobot_nilai' => 6.67,
                'urutan' => 2
            ]
        ];

        foreach ($soalIPA as $soal) {
            SoalUjian::create(array_merge($soal, ['ujian_online_id' => $ujian3->id]));
        }

        $this->command->info('Sample ujian online data created successfully!');
    }
}
