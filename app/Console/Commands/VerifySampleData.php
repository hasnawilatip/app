<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VerifySampleData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verify:sample-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify sample data creation';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("=== SAMPLE DATA VERIFICATION ===");
        $this->newLine();

        $lembagas = DB::table('lembaga')->get();

        foreach ($lembagas as $lembaga) {
            $this->info("📚 {$lembaga->nama}");
            $this->line("   - Guru: " . DB::table('guru')->where('lembaga_id', $lembaga->id)->count());
            $this->line("   - Siswa: " . DB::table('siswas')->where('lembaga_id', $lembaga->id)->count());
            $this->line("   - Wali Murid: " . DB::table('wali_murids')->where('lembaga_id', $lembaga->id)->count());
            $this->line("   - Kelas: " . DB::table('kelas')->where('lembaga_id', $lembaga->id)->count());
            $this->line("   - Mata Pelajaran: " . DB::table('mata_pelajarans')->where('lembaga_id', $lembaga->id)->count());
            $this->line("   - Tahun Ajaran: " . DB::table('tahun_ajaran')->where('lembaga_id', $lembaga->id)->count());
            $this->newLine();
        }

        $this->info("🎉 Total Summary:");
        $this->line("   - Total Users: " . DB::table('users')->count());
        $this->line("   - Total Guru: " . DB::table('guru')->count());
        $this->line("   - Total Siswa: " . DB::table('siswas')->count());
        $this->line("   - Total Wali Murid: " . DB::table('wali_murids')->count());
        $this->line("   - Total User Roles: " . DB::table('user_roles')->count());
        $this->line("   - Total Kelas: " . DB::table('kelas')->count());
        $this->line("   - Total Mata Pelajaran: " . DB::table('mata_pelajaran')->count());
        $this->line("   - Total Tahun Ajaran: " . DB::table('tahun_ajaran')->count());
        
        $this->newLine();
        $this->info("Sample data verification completed! ✅");
        
        return Command::SUCCESS;
    }
}
