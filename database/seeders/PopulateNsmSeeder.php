<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lembaga;

class PopulateNsmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil semua lembaga yang belum memiliki NSM atau NPSN
        $lembagaList = Lembaga::where(function($query) {
            $query->whereNull('nsm')->orWhere('nsm', '')
                  ->orWhereNull('npsn')->orWhere('npsn', '');
        })->get();
        
        foreach ($lembagaList as $index => $lembaga) {
            // Generate NSM dummy dengan format: 12 digit angka
            // Format: PPTTKKSSSSSS
            // PP = Provinsi (01-34)
            // TT = Tipe lembaga (10=MI, 20=MTs, 30=MA, 40=MAK)
            // KK = Kabupaten/Kota (01-99)
            // SSSSSS = Nomor Seri (000001-999999)
            
            $updateData = [];
            
            // Generate NSM jika belum ada
            if (empty($lembaga->nsm)) {
                $provinsi = str_pad(rand(11, 35), 2, '0', STR_PAD_LEFT); // 11-35 (Jawa)
                $tipeLembaga = '10'; // Default MI
                
                // Tentukan tipe berdasarkan nama lembaga
                if (stripos($lembaga->nama, 'MTs') !== false || stripos($lembaga->nama, 'Tsanawiyah') !== false) {
                    $tipeLembaga = '20';
                } elseif (stripos($lembaga->nama, 'MA') !== false || stripos($lembaga->nama, 'Aliyah') !== false) {
                    $tipeLembaga = '30';
                } elseif (stripos($lembaga->nama, 'MAK') !== false || stripos($lembaga->nama, 'Kejuruan') !== false) {
                    $tipeLembaga = '40';
                }
                
                $kabupaten = str_pad(rand(1, 99), 2, '0', STR_PAD_LEFT);
                $seri = str_pad($index + 1, 6, '0', STR_PAD_LEFT);
                
                $nsm = $provinsi . $tipeLembaga . $kabupaten . $seri;
                $updateData['nsm'] = $nsm;
            }
            
            // Generate NPSN jika belum ada (8 digit)
            if (empty($lembaga->npsn)) {
                // NPSN format: 8 digit angka
                $npsn = str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
                $updateData['npsn'] = $npsn;
            }
            
            // Update jika ada data yang perlu diupdate
            if (!empty($updateData)) {
                $lembaga->update($updateData);
                
                $updateInfo = [];
                if (isset($updateData['nsm'])) $updateInfo[] = "NSM: {$updateData['nsm']}";
                if (isset($updateData['npsn'])) $updateInfo[] = "NPSN: {$updateData['npsn']}";
                
                $this->command->info("Updated {$lembaga->nama} with " . implode(', ', $updateInfo));
            }
        }
        
        $this->command->info("Processed " . $lembagaList->count() . " lembaga records.");
    }
}
