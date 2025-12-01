<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\Siswa;

class DashboardReportSeeder extends Seeder
{
    public function run()
    {
        $this->command->info("=== LAPORAN DASHBOARD SUPERADMIN ===");
        $this->command->info("Tanggal: " . now()->format('d M Y H:i:s'));
        $this->command->info("");
        
        $lembagas = Lembaga::withCount(['guru', 'kelas', 'mataPelajaran'])->get();
        $totalGuru = 0;
        $totalSiswa = 0;
        $totalKelas = 0;
        
        foreach ($lembagas as $lembaga) {
            $siswaCount = $lembaga->siswa()->count();
            $totalGuru += $lembaga->guru_count;
            $totalSiswa += $siswaCount;
            $totalKelas += $lembaga->kelas_count;
            
            $this->command->info("📍 {$lembaga->nama} ({$lembaga->jenis})");
            $this->command->info("   └── Guru: {$lembaga->guru_count} orang");
            $this->command->info("   └── Siswa: {$siswaCount} orang");
            $this->command->info("   └── Kelas: {$lembaga->kelas_count} kelas");
            $this->command->info("   └── Mata Pelajaran: {$lembaga->mata_pelajaran_count} mapel");
            $this->command->info("");
        }
        
        $this->command->info("📊 TOTAL KESELURUHAN:");
        $this->command->info("   • Lembaga: {$lembagas->count()}");
        $this->command->info("   • Guru: {$totalGuru}");
        $this->command->info("   • Siswa: {$totalSiswa}");
        $this->command->info("   • Kelas: {$totalKelas}");
        $this->command->info("");
        
        // Test guru login
        $this->command->info("🔐 CONTOH LOGIN GURU:");
        $sampleGuru = User::guru()->with('lembaga')->limit(3)->get();
        foreach ($sampleGuru as $guru) {
            $this->command->info("   • Email: {$guru->email}");
            $this->command->info("     Password: password123");
            $this->command->info("     Lembaga: {$guru->lembaga->nama}");
            $this->command->info("");
        }
        
        // Test siswa data
        $this->command->info("👨‍🎓 CONTOH DATA SISWA:");
        $sampleSiswa = Siswa::limit(3)->get();
        foreach ($sampleSiswa as $siswa) {
            $kelasObj = \App\Models\Kelas::find($siswa->kelas_id);
            $lembaga = $kelasObj ? Lembaga::find($kelasObj->lembaga_id) : null;
            
            $this->command->info("   • Nama: {$siswa->nama}");
            $this->command->info("     NIS: {$siswa->nis}");
            $this->command->info("     Kelas: {$siswa->kelas}");
            $this->command->info("     Lembaga: " . ($lembaga ? $lembaga->nama : 'N/A'));
            $this->command->info("");
        }
        
        $this->command->info("✅ DASHBOARD SUPERADMIN SIAP DIGUNAKAN!");
        $this->command->info("📋 Silakan login ke: /admin/dashboard");
    }
}
