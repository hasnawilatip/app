<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WaliMurid;
use App\Models\Siswa;
use App\Models\Lembaga;
use Illuminate\Support\Facades\DB;

class WaliMuridSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lembaga = Lembaga::find(1);
        
        if (!$lembaga) {
            $this->command->error('Lembaga dengan ID 1 tidak ditemukan');
            return;
        }

        $waliMuridData = [
            [
                'user_id' => 1, // Dummy user ID, bisa disesuaikan 
                'nama' => 'Abdullah Hasan',
                'email' => 'abdullah.hasan@gmail.com',
                'no_telp' => '081234567881',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Raya Batujai No. 45',
                'pekerjaan' => 'Petani',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ],
            [
                'user_id' => 1, // Dummy user ID
                'nama' => 'Siti Fatimah',
                'email' => 'siti.fatimah@gmail.com',
                'no_telp' => '081234567882',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Raya Batujai No. 45',
                'pekerjaan' => 'Ibu Rumah Tangga',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ],
            [
                'user_id' => 1, // Dummy user ID
                'nama' => 'Muhammad Rahmawan',
                'email' => 'muhammad.rahmawan@gmail.com',
                'no_telp' => '081234567883',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Masjid Al-Hidayah No. 12',
                'pekerjaan' => 'Pedagang',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ],
            [
                'user_id' => 1, // Dummy user ID
                'nama' => 'Khadijah',
                'email' => 'khadijah@gmail.com',
                'no_telp' => '081234567884',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Masjid Al-Hidayah No. 12',
                'pekerjaan' => 'Guru TK',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ],
            [
                'user_id' => 1, // Dummy user ID
                'nama' => 'Hakim Suryadi',
                'email' => 'hakim.suryadi@gmail.com',
                'no_telp' => '081234567885',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Pendidikan No. 8',
                'pekerjaan' => 'PNS',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ],
            [
                'user_id' => 1, // Dummy user ID
                'nama' => 'Aminah',
                'email' => 'aminah@gmail.com',
                'no_telp' => '081234567886',
                'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Pendidikan No. 8',
                'pekerjaan' => 'Ibu Rumah Tangga',
                'lembaga_id' => $lembaga->id,
                'status' => true
            ]
        ];

        foreach ($waliMuridData as $data) {
            WaliMurid::updateOrCreate(
                [
                    'email' => $data['email'],
                    'lembaga_id' => $data['lembaga_id']
                ],
                $data
            );
        }

        $this->command->info("✅ Sample data wali murid untuk MI Fajrul Hidayah berhasil dibuat!");
        $this->command->info("✅ Total wali murid: " . WaliMurid::where('lembaga_id', $lembaga->id)->count());
    }
}
