<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lembaga;

class ContohNamaSingkatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Contoh nama singkat yang realistis untuk setiap jenis lembaga
        $contohNama = [
            'MI' => [
                'MIN 1', 'MI Al-Hidayah', 'MI Baitul Hikmah', 'MI An-Nur', 
                'MI Darul Ulum', 'MI Al-Falah', 'MI Nurul Huda'
            ],
            'MTs' => [
                'MTsN 1', 'MTs Al-Hidayah', 'MTs Unggulan', 'MTs An-Nur',
                'MTs Darul Ulum', 'MTs Al-Falah', 'MTs Nurul Huda'
            ],
            'MA' => [
                'MAN 1', 'MA Al-Hidayah', 'MA Unggulan', 'MA An-Nur',
                'MA Darul Ulum', 'MA Al-Falah', 'MA Nurul Huda'
            ]
        ];

        $lembagas = Lembaga::all();
        
        foreach ($lembagas as $index => $lembaga) {
            $jenisContoh = $contohNama[$lembaga->jenis] ?? ['Lembaga'];
            $namaContoh = $jenisContoh[array_rand($jenisContoh)];
            
            // Update nama singkat dengan contoh yang sesuai
            $lembaga->update(['nama_singkat' => $namaContoh]);
            
            $this->command->info("Updated {$lembaga->nama} ({$lembaga->jenis}) -> nama_singkat: {$namaContoh}");
        }

        $this->command->info("\n✅ Contoh nama singkat berhasil diterapkan!");
        $this->command->info("Silakan akses halaman pengaturan lembaga untuk mengubah sesuai kebutuhan.");
    }
}
