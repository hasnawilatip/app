<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run()
    {
        // Cek apakah sudah ada data
        if (Profile::count() == 0) {
            Profile::create([
                'nsm' => '111233445566',
                'npsn' => '20123456',
                'namalembaga' => 'Madrasah Aliyah Negeri 1 Jakarta',
                'email' => 'admin@man1jakarta.sch.id',
                'nohp' => '021-1234567',
                'alamatlembaga' => 'Jl. Raya Pendidikan No. 123, Jakarta Selatan 12345',
                'namakepala' => 'Dr. Ahmad Susanto, M.Pd.',
                'alamatkepala' => 'Jl. Permata Hijau No. 45, Jakarta Selatan',
                'hpkepala' => '0812-3456-7890'
            ]);
        }
    }
}
