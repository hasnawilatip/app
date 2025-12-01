<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Http\Requests\SiswaRequest;
use Illuminate\Http\Request;

class TestSiswaSubmit extends Command
{
    protected $signature = 'test:siswa-submit';
    protected $description = 'Test siswa submission process';

    public function handle()
    {
        try {
            $this->info('Testing siswa submission process...');
            
            // Get test data
            $lembaga = Lembaga::first();
            $kelas = $lembaga->kelas()->first();
            
            if (!$lembaga || !$kelas) {
                $this->error('Missing lembaga or kelas data');
                return;
            }
            
            // Test data
            $testData = [
                'nama' => 'Test Siswa ' . now()->format('His'),
                'nisn' => '1234567890',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2010-01-01',
                'alamat' => 'Jalan Test Alamat No 123, Jakarta',
                'no_telp' => '081234567890',
                'email' => 'test' . time() . '@test.com',
                'agama' => 'Islam',
                'tanggal_masuk' => now()->format('Y-m-d'),
                'nama_ayah' => 'Test Ayah',
                'nama_ibu' => 'Test Ibu'
            ];
            
            $this->info('Test data:');
            foreach ($testData as $key => $value) {
                $this->line("- $key: $value");
            }
            
            // Generate NIS
            $nis = $lembaga->generateNis();
            $this->info('Generated NIS: ' . $nis);
            
            // Create siswa manually
            $siswaData = array_merge($testData, [
                'lembaga_id' => $lembaga->id,
                'nis' => $nis,
                'status_aktif' => 1
            ]);
            
            $siswa = Siswa::create($siswaData);
            $this->info('✅ Siswa created successfully with ID: ' . $siswa->id);
            $this->info('✅ Siswa name: ' . $siswa->nama);
            $this->info('✅ Siswa NIS: ' . $siswa->nis);
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
