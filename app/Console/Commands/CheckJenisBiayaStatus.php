<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\JenisBiaya;

class CheckJenisBiayaStatus extends Command
{
    protected $signature = 'check:jenis-biaya-status';
    protected $description = 'Check jenis biaya status values';

    public function handle()
    {
        try {
            $this->info('Checking jenis biaya status values...');
            
            // Get distinct status values
            $statuses = DB::table('jenis_biayas')->distinct()->pluck('status');
            $this->info('Current status values:');
            foreach ($statuses as $status) {
                $this->line('- ' . ($status ?: 'NULL'));
            }
            
            // Get sample records
            $samples = DB::table('jenis_biayas')->limit(5)->get(['id', 'nama', 'status']);
            $this->info('\nSample records:');
            foreach ($samples as $sample) {
                $this->line("ID: {$sample->id}, Nama: {$sample->nama}, Status: " . ($sample->status ?: 'NULL'));
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }
}
