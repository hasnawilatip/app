<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\BukuInduk;

class SyncBukuInduk extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'buku-induk:sync {--force : Force sync even if buku induk exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync all students to have buku induk records';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting Buku Induk synchronization...');
        
        // Get students without buku induk
        $siswaWithoutBukuInduk = Siswa::whereDoesntHave('bukuInduk')->get();
        
        $this->info("Found {$siswaWithoutBukuInduk->count()} students without buku induk records.");
        
        if ($siswaWithoutBukuInduk->count() === 0) {
            $this->info('All students already have buku induk records.');
            return 0;
        }
        
        $bar = $this->output->createProgressBar($siswaWithoutBukuInduk->count());
        $bar->start();
        
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($siswaWithoutBukuInduk as $siswa) {
            try {
                Siswa::createBukuIndukForSiswa($siswa);
                $successCount++;
            } catch (\Exception $e) {
                $this->error("Failed to create buku induk for siswa {$siswa->id} ({$siswa->nama}): " . $e->getMessage());
                $errorCount++;
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        $this->info("Synchronization completed!");
        $this->info("Success: {$successCount}");
        
        if ($errorCount > 0) {
            $this->error("Errors: {$errorCount}");
        }
        
        // Verify results
        $remaining = Siswa::whereDoesntHave('bukuInduk')->count();
        
        if ($remaining > 0) {
            $this->warn("Warning: {$remaining} students still don't have buku induk records.");
            $this->warn("Check the error log for details: storage/logs/laravel.log");
        } else {
            $this->info("✅ All students now have buku induk records!");
        }
        
        return 0;
    }
}
