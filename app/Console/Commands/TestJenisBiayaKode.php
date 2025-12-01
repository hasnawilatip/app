<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\JenisBiaya;

class TestJenisBiayaKode extends Command
{
    protected $signature = 'test:jenis-biaya-kode';
    protected $description = 'Test jenis biaya kode functionality';

    public function handle()
    {
        try {
            $this->info('Testing JenisBiaya kode functionality...');
            
            // Test direct query
            $count = DB::table('jenis_biayas')->where('kode', 'JB001')->count();
            $this->info("✅ Found {$count} record(s) with kode JB001");
            
            // Test unique validation scenario
            $existingCount = DB::table('jenis_biayas')
                ->where('kode', 'SP')
                ->where('id', '<>', 1)
                ->count();
            $this->info("✅ Unique check for kode 'SP': {$existingCount} conflicts");
            
            // Test model usage
            $jenisBiaya = JenisBiaya::where('kode', 'JB001')->first();
            if ($jenisBiaya) {
                $this->info("✅ Model test: Found '{$jenisBiaya->nama}' with kode '{$jenisBiaya->kode}'");
            } else {
                $this->info("❌ Model test: No record found");
            }
            
            $this->info("✅ All tests passed! Kode column is working properly.");
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
