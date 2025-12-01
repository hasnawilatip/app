<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Lembaga;

class FixAdminLembaga extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:admin-lembaga';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix admin lembaga assignment and check penerimaan data';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Checking admin lembaga assignment...');
        
        $admin = User::where('email', 'superadmin@admin.com')->first();
        
        if (!$admin) {
            $this->error('Superadmin user not found!');
            return Command::FAILURE;
        }
        
        $this->info("✓ Superadmin found: {$admin->name}");
        $this->info("  Current lembaga_id: " . ($admin->lembaga_id ?? 'NULL'));
        
        // Get all lembaga
        $lembagaList = Lembaga::all(['id', 'nama']);
        $this->info("Available Lembaga:");
        foreach ($lembagaList as $lembaga) {
            $this->line("  {$lembaga->id} - {$lembaga->nama}");
        }
        
        // Assign to first lembaga if not assigned
        if (!$admin->lembaga_id && $lembagaList->count() > 0) {
            $firstLembaga = $lembagaList->first();
            $admin->lembaga_id = $firstLembaga->id;
            $admin->save();
            $this->info("✓ Assigned superadmin to lembaga: {$firstLembaga->nama} (ID: {$firstLembaga->id})");
        } else if ($admin->lembaga_id) {
            $currentLembaga = $lembagaList->where('id', $admin->lembaga_id)->first();
            if ($currentLembaga) {
                $this->info("✓ Admin already assigned to: {$currentLembaga->nama}");
            } else {
                $this->warn("⚠ Admin assigned to non-existent lembaga ID: {$admin->lembaga_id}");
            }
        }
        
        // Check penerimaan data
        $this->info("\nChecking penerimaan siswa data...");
        $totalPenerimaan = \App\Models\PenerimaanSiswaBaru::count();
        $this->info("Total penerimaan records: {$totalPenerimaan}");
        
        if ($totalPenerimaan > 0) {
            $this->info("Sample records:");
            $sampleRecords = \App\Models\PenerimaanSiswaBaru::with('lembaga')
                ->take(3)
                ->get(['id', 'nama_lengkap', 'status', 'lembaga_id']);
                
            foreach ($sampleRecords as $record) {
                $this->line("  ID: {$record->id} - {$record->nama_lengkap} - {$record->status} - Lembaga: {$record->lembaga->nama}");
            }
        }
        
        return Command::SUCCESS;
    }
}
