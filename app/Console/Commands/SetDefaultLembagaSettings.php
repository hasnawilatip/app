<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lembaga;

class SetDefaultLembagaSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lembaga:set-default-settings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set default settings untuk semua lembaga yang belum memiliki pengaturan';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Setting default settings untuk lembaga...');
        
        $lembagaList = Lembaga::whereNull('timezone')
                            ->orWhereNull('date_format')
                            ->orWhereNull('time_format')
                            ->orWhereNull('language')
                            ->get();

        if ($lembagaList->isEmpty()) {
            $this->info('Semua lembaga sudah memiliki settings lengkap.');
            return Command::SUCCESS;
        }

        foreach ($lembagaList as $lembaga) {
            $lembaga->update([
                'timezone' => $lembaga->timezone ?? 'Asia/Jakarta',
                'date_format' => $lembaga->date_format ?? 'd/m/Y',
                'time_format' => $lembaga->time_format ?? 'H:i',
                'language' => $lembaga->language ?? 'id',
            ]);
            
            $this->line("✓ {$lembaga->nama} - settings updated");
        }

        $this->info("Berhasil mengupdate {$lembagaList->count()} lembaga dengan default settings.");
        return Command::SUCCESS;
    }
}
