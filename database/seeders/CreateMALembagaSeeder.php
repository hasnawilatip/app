<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lembaga;
use App\Models\User;

class CreateMALembagaSeeder extends Seeder
{
    public function run()
    {
        // Check if MA lembaga exists
        $maLembaga = Lembaga::where('jenis', 'MA')->first();
        
        if (!$maLembaga) {
            $this->command->info("Creating MA lembaga...");
            
            $maLembaga = Lembaga::create([
                'nama' => 'MA Al-Furqan',
                'jenis' => 'MA',
                'alamat' => 'Jl. Ilmu Pengetahuan No. 78, Jakarta Barat',
                'phone' => '021-5345678',
                'email' => 'info@ma-alfurqan.sch.id',
                'kepala_sekolah' => 'Prof. Dr. H. Muhammad Ali, M.A',
                'kode_lembaga' => 'MA001',
                'yayasan_id' => 1,
                'status' => true
            ]);
            
            $this->command->info("MA lembaga created: " . $maLembaga->nama);
            
            // Now run MultiLembagaGuruSeeder specifically for this lembaga
            $multiSeeder = new MultiLembagaGuruSeeder();
            $multiSeeder->setCommand($this->command);
            $multiSeeder->run();
            
        } else {
            $this->command->info("MA lembaga already exists: " . $maLembaga->nama);
            
            // Check guru count
            $guruCount = User::guru()->where('lembaga_id', $maLembaga->id)->count();
            $this->command->info("Current guru count for MA: " . $guruCount);
        }
    }
}
