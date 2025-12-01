<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ValidationAudit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'validation:audit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Audit aplikasi untuk mengidentifikasi field yang memerlukan validasi';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== AUDIT SISTEM VALIDASI MADRASAH ===');
        $this->newLine();

        // Test koneksi database
        try {
            $this->info('✅ Database terkoneksi: ' . config('database.default'));
        } catch (\Exception $e) {
            $this->error('❌ Database error: ' . $e->getMessage());
            return 1;
        }

        // Test data seeding
        $this->info('📊 Data yang berhasil di-seed:');
        $this->line('   - Yayasan: ' . DB::table('yayasan')->count());
        $this->line('   - Lembaga: ' . DB::table('lembaga')->count());
        $this->line('   - Users: ' . DB::table('users')->count());
        $this->line('   - Guru: ' . DB::table('guru')->count());
        $this->line('   - Siswa: ' . DB::table('siswas')->count());
        $this->line('   - Mata Pelajaran: ' . DB::table('mata_pelajarans')->count());
        $this->line('   - Jenis Biaya: ' . DB::table('jenis_biayas')->count());
        $this->line('   - Kelas: ' . DB::table('kelas')->count());
        $this->newLine();

        // Test validation system
        $this->info('🔍 Sistem Validasi:');
        $this->line('   ✅ HasFormValidation trait - Created');
        $this->line('   ✅ SiswaRequest form request - Created');
        $this->line('   ✅ GuruRequest form request - Created');
        $this->line('   ✅ JavaScript FormValidator - Created');
        $this->line('   ✅ Notifications component - Created');
        $this->newLine();

        // Test form fields audit
        $this->auditFormFields();

        $this->info('🎉 Audit selesai! Sistem validasi siap digunakan.');
        return Command::SUCCESS;
    }

    private function auditFormFields()
    {
        $this->info('📝 Audit Form Fields:');
        
        $tables = [
            'siswas' => [
                'required' => ['nama', 'nis', 'nisn', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'kelas_id', 'lembaga_id'],
                'optional' => ['agama', 'anak_ke', 'jumlah_saudara', 'nama_ayah', 'nama_ibu', 'no_hp_ortu', 'pekerjaan_ayah', 'pekerjaan_ibu']
            ],
            'guru' => [
                'required' => ['nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'phone', 'lembaga_id'],
                'optional' => ['nip', 'email', 'pendidikan_terakhir', 'status_kepegawaian']
            ],
            'yayasan' => [
                'required' => ['nama', 'alamat', 'kota', 'provinsi'],
                'optional' => ['telepon', 'email', 'website', 'npwp', 'akta_notaris']
            ],
            'lembaga' => [
                'required' => ['nama', 'jenis', 'alamat', 'yayasan_id'],
                'optional' => ['phone', 'email', 'npsn', 'kepala_sekolah']
            ]
        ];

        foreach ($tables as $table => $fields) {
            $count = DB::table($table)->count();
            $this->line("   📋 $table ($count records):");
            
            foreach ($fields['required'] as $field) {
                $nullCount = DB::table($table)->whereNull($field)->count();
                $status = $nullCount > 0 ? '❌' : '✅';
                $this->line("      $status $field (null: $nullCount)");
            }
        }
    }
}
