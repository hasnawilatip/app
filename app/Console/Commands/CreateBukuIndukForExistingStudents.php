<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\BukuInduk;

class CreateBukuIndukForExistingStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'buku-induk:create-for-existing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create buku induk records for existing students who don\'t have one';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Creating buku induk records for existing students...');
        
        // Get students who don't have buku induk yet
        $siswaWithoutBukuInduk = Siswa::whereDoesntHave('bukuInduk')->get();
        
        $this->info("Found {$siswaWithoutBukuInduk->count()} students without buku induk records.");
        
        if ($siswaWithoutBukuInduk->count() === 0) {
            $this->info('All students already have buku induk records.');
            return Command::SUCCESS;
        }
        
        $progressBar = $this->output->createProgressBar($siswaWithoutBukuInduk->count());
        $progressBar->start();
        
        $created = 0;
        $errors = 0;
        
        foreach ($siswaWithoutBukuInduk as $siswa) {
            try {
                // Generate unique no_induk
                $tahun = date('Y');
                $lastNumber = BukuInduk::where('no_induk', 'like', "BI{$tahun}%")
                    ->orderBy('no_induk', 'desc')
                    ->first();
                
                if ($lastNumber) {
                    $lastNum = (int) substr($lastNumber->no_induk, -4);
                    $newNumber = $lastNum + 1;
                } else {
                    $newNumber = 1;
                }
                
                $noInduk = "BI{$tahun}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
                
                // Generate unique nomor_induk to avoid constraint issues  
                $nomorInduk = "BI/" . $tahun . "/" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
                
                BukuInduk::create([
                    'siswa_id' => $siswa->id,
                    'no_induk' => $noInduk,
                    'nomor_induk' => $nomorInduk, // This field also needs to be unique
                    'tahun_masuk' => $siswa->created_at ? $siswa->created_at->year : date('Y'),
                    'tanggal_masuk' => $siswa->created_at ?? now(),
                    'status_verifikasi' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $created++;
            } catch (\Exception $e) {
                $this->error("Error creating buku induk for {$siswa->nama}: " . $e->getMessage());
                $errors++;
            }
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->newLine();
        
        $this->info("Successfully created {$created} buku induk records.");
        if ($errors > 0) {
            $this->warn("Encountered {$errors} errors.");
        }
        
        return Command::SUCCESS;
    }
}
