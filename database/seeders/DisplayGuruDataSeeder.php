<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;

class DisplayGuruDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('=== DAFTAR GURU ===');
        $this->command->info('');
        
        $gurus = User::guru()->with('guru')->get();
        
        foreach ($gurus as $index => $guru) {
            $this->command->info(($index + 1) . '. ' . $guru->name);
            $this->command->info('   Email: ' . $guru->email);
            $this->command->info('   Jabatan: ' . ($guru->guru->jabatan ?? 'N/A'));
            $this->command->info('   Status Kepegawaian: ' . ($guru->guru->status_kepegawaian ?? 'N/A'));
            $this->command->info('   NIP: ' . ($guru->guru->nip ?? 'Tidak ada'));
            $this->command->info('   Phone: ' . ($guru->phone ?? 'N/A'));
            $this->command->info('');
        }
        
        $this->command->info('Total Guru: ' . $gurus->count());
        $this->command->info('Password default untuk semua guru: password123');
    }
}
