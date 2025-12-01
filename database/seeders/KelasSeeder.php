<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use App\Models\User;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get first lembaga
        $lembaga = Lembaga::first();
        if (!$lembaga) {
            $this->command->error('No lembaga found! Please create a lembaga first.');
            return;
        }

        // Create tahun ajaran if not exists
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        if (!$tahunAjaran) {
            $tahunAjaran = TahunAjaran::create([
                'nama' => '2024/2025',
                'tanggal_mulai' => '2024-07-15',
                'tanggal_selesai' => '2025-06-30',
                'is_active' => true
            ]);
        }

        // Get some guru for wali kelas
        $guruList = User::guru()->where('lembaga_id', $lembaga->id)->limit(9)->get();

        $kelasData = [
            ['nama' => '7A', 'tingkat' => 7, 'kapasitas' => 32],
            ['nama' => '7B', 'tingkat' => 7, 'kapasitas' => 30],
            ['nama' => '7C', 'tingkat' => 7, 'kapasitas' => 31],
            ['nama' => '8A', 'tingkat' => 8, 'kapasitas' => 28],
            ['nama' => '8B', 'tingkat' => 8, 'kapasitas' => 29],
            ['nama' => '8C', 'tingkat' => 8, 'kapasitas' => 30],
            ['nama' => '9A', 'tingkat' => 9, 'kapasitas' => 25],
            ['nama' => '9B', 'tingkat' => 9, 'kapasitas' => 27],
            ['nama' => '9C', 'tingkat' => 9, 'kapasitas' => 26]
        ];

        $createdCount = 0;
        foreach ($kelasData as $index => $kelas) {
            if (!Kelas::where('nama', $kelas['nama'])->where('lembaga_id', $lembaga->id)->exists()) {
                $waliKelas = $guruList->get($index % $guruList->count());
                
                Kelas::create([
                    'nama' => $kelas['nama'],
                    'tingkat' => $kelas['tingkat'],
                    'jurusan' => null, // MTs tidak ada jurusan
                    'wali_kelas_id' => $waliKelas ? $waliKelas->guru->id ?? null : null,
                    'lembaga_id' => $lembaga->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'kapasitas' => $kelas['kapasitas'],
                    'status' => true
                ]);
                $createdCount++;
            }
        }

        $this->command->info("Created {$createdCount} kelas records!");
        
        // Show total count
        $totalKelas = Kelas::where('lembaga_id', $lembaga->id)->count();
        $this->command->info("Total kelas in database: {$totalKelas}");
    }
}
