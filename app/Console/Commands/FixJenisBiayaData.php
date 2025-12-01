<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixJenisBiayaData extends Command
{
    protected $signature = 'fix:jenis-biaya-data';
    protected $description = 'Fix jenis_biayas data with missing kode values';

    public function handle()
    {
        try {
            $this->info('Checking jenis_biayas data...');
            
            // Get all records
            $jenisBiayas = DB::table('jenis_biayas')->get();
            $this->info('Total records found: ' . $jenisBiayas->count());
            
            if ($jenisBiayas->isEmpty()) {
                $this->info('No data found in jenis_biayas table');
                return;
            }
            
            $updated = 0;
            foreach ($jenisBiayas as $jenisBiaya) {
                $this->line("ID: {$jenisBiaya->id}, Nama: {$jenisBiaya->nama}, Kode: " . ($jenisBiaya->kode ?: 'NULL'));
                
                // If kode is empty, generate one
                if (empty($jenisBiaya->kode)) {
                    $kode = 'JB' . str_pad($jenisBiaya->id, 3, '0', STR_PAD_LEFT);
                    
                    // Make sure kode is unique
                    $attempt = 1;
                    $originalKode = $kode;
                    while (DB::table('jenis_biayas')->where('kode', $kode)->where('id', '!=', $jenisBiaya->id)->exists()) {
                        $kode = $originalKode . str_pad($attempt, 2, '0', STR_PAD_LEFT);
                        $attempt++;
                    }
                    
                    DB::table('jenis_biayas')
                        ->where('id', $jenisBiaya->id)
                        ->update(['kode' => $kode]);
                    
                    $this->info("✅ Updated ID {$jenisBiaya->id} with kode: {$kode}");
                    $updated++;
                }
            }
            
            $this->info("✅ Fixed {$updated} records with missing kode values");
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
