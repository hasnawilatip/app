<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Yayasan;
use Illuminate\Support\Facades\DB;

class YayasanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Periksa apakah ada data yayasan yang sudah ada
        $yayasanExists = DB::table('yayasan')->exists();

        if (!$yayasanExists) {
            // Buat data yayasan
            Yayasan::create([
                'nama' => 'Yayasan Pendidikan Islam Al-Hidayah',
                'kode' => 'YPI-AH',
                'alamat' => 'Jl. Pendidikan No. 123, Kelurahan Sejahtera',
                'kota' => 'Jakarta Selatan',
                'provinsi' => 'DKI Jakarta',
                'telepon' => '021-12345678',
                'email' => 'info@al-hidayah.edu.id',
                'website' => 'https://www.al-hidayah.edu.id',
                'logo' => null, // Akan diupdate nanti jika ada logo
                'deskripsi' => 'Yayasan Pendidikan Islam Al-Hidayah didirikan pada tahun 1985 dan berfokus pada pendidikan Islam berkualitas untuk semua jenjang pendidikan.',
                'visi' => 'Menjadi lembaga pendidikan Islam terdepan yang menghasilkan generasi beriman, berilmu, dan berakhlak mulia.',
                'misi' => 'Menyelenggarakan pendidikan Islam berkualitas, Membangun karakter Islami, Mengembangkan potensi peserta didik secara optimal, Membekali keterampilan hidup dan jiwa kepemimpinan.',
                'status' => true
            ]);

            $this->command->info('Data yayasan berhasil dibuat!');
        } else {
            $this->command->info('Data yayasan sudah ada, tidak perlu dibuat lagi.');
        }
    }
}
