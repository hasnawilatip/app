<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Lembaga;

class CheckGuruDataSeeder extends Seeder
{
    public function run()
    {
        $lembagas = Lembaga::all();
        $totalGuru = 0;
        
        $this->command->info("=== LAPORAN DATA GURU PER LEMBAGA ===");
        $this->command->info("Total Lembaga: " . $lembagas->count());
        $this->command->info("");
        
        foreach ($lembagas as $lembaga) {
            $guruCount = User::guru()->where('lembaga_id', $lembaga->id)->count();
            $totalGuru += $guruCount;
            
            $this->command->info("Lembaga: {$lembaga->nama}");
            $this->command->info("Jenis: {$lembaga->jenis}");
            $this->command->info("Total Guru: {$guruCount}");
            $this->command->info("---");
        }
        
        $this->command->info("TOTAL GURU DI SELURUH LEMBAGA: {$totalGuru}");
        
        // Show sample guru data
        $this->command->info("\n=== CONTOH DATA GURU ===");
        $sampleGuru = User::guru()->limit(5)->get();
        
        foreach ($sampleGuru as $user) {
            $lembaga = Lembaga::find($user->lembaga_id);
            $guru = \App\Models\Guru::where('user_id', $user->id)->first();
            
            $this->command->info("Nama: {$user->name}");
            $this->command->info("Email: {$user->email}");
            $this->command->info("Lembaga: " . ($lembaga ? $lembaga->nama : 'N/A'));
            $this->command->info("Status: " . ($guru ? $guru->status_kepegawaian : 'N/A'));
            $this->command->info("Password: password123");
            $this->command->info("---");
        }
    }
}
