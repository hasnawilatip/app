<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lembaga;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

class TestSiswaData extends Command
{
    protected $signature = 'test:siswa-data';
    protected $description = 'Test siswa form data and requirements';

    public function handle()
    {
        try {
            $this->info('Testing siswa form requirements...');
            
            // Check lembaga
            $lembaga = Lembaga::first();
            if (!$lembaga) {
                $this->error('No lembaga found! Creating test lembaga...');
                $lembaga = Lembaga::create([
                    'nama_lembaga' => 'Test Lembaga',
                    'alamat_lembaga' => 'Test Address',
                    'kode_lembaga' => 'TST',
                    'npsn' => '12345678',
                    'nsm' => '111233340125'
                ]);
                $this->info('Test lembaga created with ID: ' . $lembaga->id);
            }
            
            // Check kelas
            $kelas = $lembaga->kelas()->first();
            if (!$kelas) {
                $this->error('No kelas found for lembaga! Creating test kelas...');
                $kelas = Kelas::create([
                    'lembaga_id' => $lembaga->id,
                    'nama_kelas' => 'VII-A',
                    'nama' => 'VII-A',
                    'tingkat' => 7,
                    'kapasitas' => 30
                ]);
                $this->info('Test kelas created with ID: ' . $kelas->id);
            }
            
            // Test NIS generation
            $nis = $lembaga->generateNis();
            $this->info('Generated NIS: ' . $nis);
            
            // Check siswas table structure
            $columns = DB::select('DESCRIBE siswas');
            $this->info('Siswas table columns:');
            foreach ($columns as $column) {
                $this->line('- ' . $column->Field . ' (' . $column->Type . ')');
            }
            
            $this->info('✅ All requirements met! Form should work properly.');
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
