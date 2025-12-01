<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Guru;
use App\Models\Lembaga;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompleteGuruDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get first lembaga
        $lembaga = Lembaga::first();
        if (!$lembaga) {
            $this->command->error('No lembaga found! Please create a lembaga first.');
            return;
        }

        // Additional guru data
        $additionalGuruData = [
            [
                'name' => 'Dr. Hj. Salmah Wati, M.Pd',
                'email' => 'salmah.wati@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567802',
                'alamat' => 'Jl. Pendidikan No. 11, Jakarta Pusat',
                'nip' => '19750820 199703 2 008',
                'jabatan' => 'Kepala Sekolah',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '1997-03-15'
            ],
            [
                'name' => 'H. Muhammad Salim, S.Pd.I, M.A',
                'email' => 'muhammad.salim@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567803',
                'alamat' => 'Jl. Masjid Raya No. 23, Jakarta Timur',
                'nip' => '19700615 199101 1 009',
                'jabatan' => 'Wakil Kepala Sekolah',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '1991-01-10'
            ],
            [
                'name' => 'Hj. Fatimah Sari, S.Pd',
                'email' => 'fatimah.sari@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567804',
                'alamat' => 'Jl. Melur No. 45, Jakarta Selatan',
                'nip' => '19821105 200604 2 010',
                'jabatan' => 'Guru Kelas VII',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2006-04-12'
            ],
            [
                'name' => 'Ahmad Syarif, S.Pd, M.Si',
                'email' => 'ahmad.syarif@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567805',
                'alamat' => 'Jl. Scientist No. 78, Jakarta Barat',
                'nip' => '19800912 200801 1 011',
                'jabatan' => 'Guru Fisika',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2008-01-20'
            ],
            [
                'name' => 'Siti Maryam, S.Pd',
                'email' => 'siti.maryam@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567806',
                'alamat' => 'Jl. Dahlia No. 12, Jakarta Utara',
                'nip' => null,
                'jabatan' => 'Guru Kimia',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2020-08-15'
            ],
            [
                'name' => 'Ridwan Kamil, S.Pd',
                'email' => 'ridwan.kamil@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567807',
                'alamat' => 'Jl. Pahlawan No. 89, Jakarta Timur',
                'nip' => null,
                'jabatan' => 'Guru Biologi',
                'status_pegawai' => 'GTT',
                'tanggal_mulai_tugas' => '2019-07-01'
            ],
            [
                'name' => 'Dewi Kartika, S.Pd',
                'email' => 'dewi.kartika@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567808',
                'alamat' => 'Jl. Kartika No. 34, Jakarta Selatan',
                'nip' => '19890422 201205 2 012',
                'jabatan' => 'Guru Geografi',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2012-05-14'
            ],
            [
                'name' => 'Ibrahim Khalil, S.Pd.I',
                'email' => 'ibrahim.khalil@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567809',
                'alamat' => 'Jl. Madinah No. 56, Jakarta Pusat',
                'nip' => null,
                'jabatan' => 'Guru Sejarah Islam',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2021-01-18'
            ],
            [
                'name' => 'Nurul Hidayah, S.Pd',
                'email' => 'nurul.hidayah@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567810',
                'alamat' => 'Jl. Hidayah No. 67, Jakarta Barat',
                'nip' => null,
                'jabatan' => 'Guru Ekonomi',
                'status_pegawai' => 'GTY',
                'tanggal_mulai_tugas' => '2018-02-28'
            ],
            [
                'name' => 'Bayu Setiawan, S.Pd',
                'email' => 'bayu.setiawan@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567811',
                'alamat' => 'Jl. Setia No. 90, Jakarta Utara',
                'nip' => '19920707 201603 1 013',
                'jabatan' => 'Guru Sosiologi',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2016-03-25'
            ],
            [
                'name' => 'Ratna Sari, S.Pd',
                'email' => 'ratna.sari@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567812',
                'alamat' => 'Jl. Ratna No. 23, Jakarta Selatan',
                'nip' => null,
                'jabatan' => 'Guru Sejarah Indonesia',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2022-08-01'
            ],
            [
                'name' => 'Hadi Purnomo, S.Pd',
                'email' => 'hadi.purnomo@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567813',
                'alamat' => 'Jl. Purnama No. 45, Jakarta Timur',
                'nip' => null,
                'jabatan' => 'Guru Bahasa Arab',
                'status_pegawai' => 'GTT',
                'tanggal_mulai_tugas' => '2020-09-14'
            ]
        ];

        $createdCount = 0;
        foreach ($additionalGuruData as $data) {
            // Skip if user already exists
            if (User::where('email', $data['email'])->exists()) {
                continue;
            }

            // Create user
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => $data['phone'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'lembaga_id' => $lembaga->id,
                'status' => true,
                'remember_token' => Str::random(10),
            ]);

            // Create user role
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => 'guru',
                'lembaga_id' => $lembaga->id,
                'is_active' => true
            ]);

            // Create guru profile
            Guru::create([
                'nip' => $data['nip'],
                'user_id' => $user->id,
                'lembaga_id' => $lembaga->id,
                'nama' => $data['name'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1985-01-01',
                'alamat' => $data['alamat'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => $data['tanggal_mulai_tugas'],
                'status_kepegawaian' => $data['status_pegawai'],
                'status' => true
            ]);

            $createdCount++;
        }

        // Create mata pelajaran if not exists
        $mataPelajaranData = [
            ['nama' => 'Matematika', 'kode' => 'MTK', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Bahasa Inggris', 'kode' => 'BING', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'IPA Terpadu', 'kode' => 'IPA', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'IPS Terpadu', 'kode' => 'IPS', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Pendidikan Agama Islam', 'kode' => 'PAI', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'kode' => 'PKN', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Seni Budaya', 'kode' => 'SBD', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Pendidikan Jasmani, Olahraga dan Kesehatan', 'kode' => 'PJOK', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Prakarya', 'kode' => 'PKY', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Bimbingan Konseling', 'kode' => 'BK', 'kelompok' => 'Wajib', 'tingkat' => 7],
            ['nama' => 'Teknologi Informasi dan Komunikasi', 'kode' => 'TIK', 'kelompok' => 'Muatan Lokal', 'tingkat' => 7],
            ['nama' => 'Bahasa Arab', 'kode' => 'ARAB', 'kelompok' => 'Muatan Lokal', 'tingkat' => 7],
            ['nama' => 'Sejarah Kebudayaan Islam', 'kode' => 'SKI', 'kelompok' => 'Muatan Lokal', 'tingkat' => 7],
            ['nama' => 'Fisika', 'kode' => 'FIS', 'kelompok' => 'Wajib', 'tingkat' => 8],
            ['nama' => 'Kimia', 'kode' => 'KIM', 'kelompok' => 'Wajib', 'tingkat' => 8],
            ['nama' => 'Biologi', 'kode' => 'BIO', 'kelompok' => 'Wajib', 'tingkat' => 8],
            ['nama' => 'Geografi', 'kode' => 'GEO', 'kelompok' => 'Wajib', 'tingkat' => 8],
            ['nama' => 'Sejarah Indonesia', 'kode' => 'SEIND', 'kelompok' => 'Wajib', 'tingkat' => 8],
            ['nama' => 'Ekonomi', 'kode' => 'EKO', 'kelompok' => 'Wajib', 'tingkat' => 9],
            ['nama' => 'Sosiologi', 'kode' => 'SOS', 'kelompok' => 'Wajib', 'tingkat' => 9]
        ];

        $mataPelajaranCount = 0;
        foreach ($mataPelajaranData as $mapel) {
            if (!MataPelajaran::where('kode', $mapel['kode'])->where('lembaga_id', $lembaga->id)->exists()) {
                MataPelajaran::create([
                    'nama' => $mapel['nama'],
                    'kode' => $mapel['kode'],
                    'kelompok' => $mapel['kelompok'],
                    'tingkat' => $mapel['tingkat'],
                    'lembaga_id' => $lembaga->id,
                    'status' => true
                ]);
                $mataPelajaranCount++;
            }
        }

        $this->command->info("Created {$createdCount} additional guru and {$mataPelajaranCount} mata pelajaran records!");
        
        // Show total count
        $totalGuru = User::guru()->where('lembaga_id', $lembaga->id)->count();
        $this->command->info("Total guru in database: {$totalGuru}");
    }
}
