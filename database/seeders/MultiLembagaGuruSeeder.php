<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Guru;
use App\Models\Lembaga;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MultiLembagaGuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all lembaga or create sample ones
        $lembagas = Lembaga::all();
        
        if ($lembagas->isEmpty()) {
            // Create sample lembaga
            $lembagas = collect([
                Lembaga::create([
                    'nama' => 'MTs Al-Hikmah',
                    'jenis' => 'MTs',
                    'alamat' => 'Jl. Pendidikan No. 123, Jakarta Timur',
                    'phone' => '021-8123456',
                    'email' => 'info@mts-alhikmah.sch.id',
                    'kepala_sekolah' => 'Dr. H. Ahmad Syarif, M.Pd.I',
                    'kode_lembaga' => 'MTS001',
                    'yayasan_id' => 1,
                    'status' => true
                ]),
                Lembaga::create([
                    'nama' => 'MI Darul Ulum',
                    'jenis' => 'MI',
                    'alamat' => 'Jl. Madrasah No. 45, Jakarta Selatan',
                    'phone' => '021-7234567',
                    'email' => 'info@mi-darulum.sch.id',
                    'kepala_sekolah' => 'Hj. Siti Aisyah, S.Pd.I',
                    'kode_lembaga' => 'MI001',
                    'yayasan_id' => 1,
                    'status' => true
                ]),
                Lembaga::create([
                    'nama' => 'MA Al-Furqan',
                    'jenis' => 'MA',
                    'alamat' => 'Jl. Ilmu Pengetahuan No. 78, Jakarta Barat',
                    'phone' => '021-5345678',
                    'email' => 'info@ma-alfurqan.sch.id',
                    'kepala_sekolah' => 'Prof. Dr. H. Muhammad Ali, M.A',
                    'kode_lembaga' => 'MA001',
                    'yayasan_id' => 1,
                    'status' => true
                ])
            ]);
        }

        // Create tahun ajaran if not exists
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        if (!$tahunAjaran) {
            $tahunAjaran = TahunAjaran::create([
                'nama' => '2024/2025',
                'tanggal_mulai' => '2024-07-15',
                'tanggal_selesai' => '2025-06-30',
                'is_active' => true
            ]);
        }

        foreach ($lembagas as $lembaga) {
            $this->createGuruForLembaga($lembaga);
            $this->createMataPelajaranForLembaga($lembaga);
            $this->createKelasForLembaga($lembaga, $tahunAjaran);
        }
    }

    private function createGuruForLembaga($lembaga)
    {
        $lembagaSlug = strtolower(str_replace([' ', '-'], '', $lembaga->nama));
        
        // Template guru berdasarkan jenis lembaga
        $guruTemplates = $this->getGuruTemplatesByJenis($lembaga->jenis);
        
        $createdCount = 0;
        foreach ($guruTemplates as $template) {
            $email = $template['username'] . '@' . $lembagaSlug . '.sch.id';
            
            // Skip if user already exists
            if (User::where('email', $email)->exists()) {
                continue;
            }

            // Create user
            $user = User::create([
                'name' => $template['name'],
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => $template['phone'],
                'jenis_kelamin' => $template['jenis_kelamin'],
                'alamat' => $template['alamat'],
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
                'nip' => $template['nip'],
                'user_id' => $user->id,
                'lembaga_id' => $lembaga->id,
                'nama' => $template['name'],
                'jenis_kelamin' => $template['jenis_kelamin'],
                'tempat_lahir' => $template['tempat_lahir'],
                'tanggal_lahir' => $template['tanggal_lahir'],
                'alamat' => $template['alamat'],
                'phone' => $template['phone'],
                'email' => $email,
                'pendidikan_terakhir' => $template['pendidikan'],
                'tanggal_masuk' => $template['tanggal_masuk'],
                'status_kepegawaian' => $template['status_pegawai'],
                'status' => true
            ]);

            $createdCount++;
        }

        $this->command->info("Created {$createdCount} guru for {$lembaga->nama}");
    }

    private function getGuruTemplatesByJenis($jenisLembaga)
    {
        $baseYear = 2024;
        $phoneBase = '08123456';
        
        if ($jenisLembaga === 'MI') {
            return [
                [
                    'name' => 'Hj. Fatimah Zahra, S.Pd.I',
                    'username' => 'fatimah.zahra',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '701',
                    'alamat' => 'Jl. Pendidikan Dasar No. 12, Jakarta',
                    'nip' => '19800215 200604 2 001',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1980-02-15',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2006-04-01'
                ],
                [
                    'name' => 'Ahmad Hidayat, S.Pd',
                    'username' => 'ahmad.hidayat',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '702',
                    'alamat' => 'Jl. Guru No. 23, Jakarta',
                    'nip' => '19850310 200901 1 002',
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1985-03-10',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2009-01-15'
                ],
                [
                    'name' => 'Siti Khadijah, S.Pd.I',
                    'username' => 'siti.khadijah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '703',
                    'alamat' => 'Jl. Al-Qur\'an No. 45, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1988-07-20',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2015-08-01'
                ],
                [
                    'name' => 'Muhammad Yusuf, S.Pd',
                    'username' => 'muhammad.yusuf',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '704',
                    'alamat' => 'Jl. Matematika No. 67, Jakarta',
                    'nip' => '19820425 201103 1 003',
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1982-04-25',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2011-03-10'
                ],
                [
                    'name' => 'Aisyah Rahman, S.Pd',
                    'username' => 'aisyah.rahman',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '705',
                    'alamat' => 'Jl. Bahasa No. 89, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1990-11-15',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'GTT',
                    'tanggal_masuk' => '2018-07-15'
                ],
                [
                    'name' => 'Abdullah Malik, S.Pd.I',
                    'username' => 'abdullah.malik',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '706',
                    'alamat' => 'Jl. Iqra No. 12, Jakarta',
                    'nip' => '19870908 201205 1 004',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1987-09-08',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2012-05-20'
                ],
                [
                    'name' => 'Nur Halimah, S.Pd',
                    'username' => 'nur.halimah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '707',
                    'alamat' => 'Jl. Seni No. 34, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1992-01-30',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2019-01-08'
                ],
                [
                    'name' => 'Hasan Basri, S.Pd',
                    'username' => 'hasan.basri',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '708',
                    'alamat' => 'Jl. Olahraga No. 56, Jakarta',
                    'nip' => '19840612 201001 1 005',
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1984-06-12',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2010-01-25'
                ],
                [
                    'name' => 'Mariam Salsabila, S.Pd',
                    'username' => 'mariam.salsabila',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '709',
                    'alamat' => 'Jl. Prakarya No. 78, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1991-03-18',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'GTY',
                    'tanggal_masuk' => '2016-08-12'
                ],
                [
                    'name' => 'Ibrahim Khalil, S.Kom',
                    'username' => 'ibrahim.khalil',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '710',
                    'alamat' => 'Jl. Teknologi No. 90, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1989-12-05',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2020-09-01'
                ],
                [
                    'name' => 'Zainab Fatimah, S.Pd',
                    'username' => 'zainab.fatimah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '711',
                    'alamat' => 'Jl. Bimbingan No. 11, Jakarta',
                    'nip' => '19860722 201403 2 006',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1986-07-22',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2014-03-15'
                ]
            ];
        } elseif ($jenisLembaga === 'MTs') {
            return [
                [
                    'name' => 'Dr. H. Ahmad Syarif, M.Pd.I',
                    'username' => 'ahmad.syarif',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '801',
                    'alamat' => 'Jl. Kepala Sekolah No. 1, Jakarta',
                    'nip' => '19751020 199803 1 001',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1975-10-20',
                    'pendidikan' => 'S3',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '1998-03-01'
                ],
                [
                    'name' => 'Hj. Siti Aminah, S.Pd, M.Pd',
                    'username' => 'siti.aminah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '802',
                    'alamat' => 'Jl. Wakil Kepala No. 2, Jakarta',
                    'nip' => '19780315 200104 2 002',
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1978-03-15',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2001-04-10'
                ],
                [
                    'name' => 'Muhammad Ridwan, S.Pd, M.Si',
                    'username' => 'muhammad.ridwan',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '803',
                    'alamat' => 'Jl. Matematika No. 15, Jakarta',
                    'nip' => '19820505 200603 1 003',
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1982-05-05',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2006-03-15'
                ],
                [
                    'name' => 'Fatimah Azzahra, S.Pd.I',
                    'username' => 'fatimah.azzahra',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '804',
                    'alamat' => 'Jl. Bahasa Indonesia No. 25, Jakarta',
                    'nip' => '19850820 201001 2 004',
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1985-08-20',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2010-01-20'
                ],
                [
                    'name' => 'Yusuf Hakim, S.Pd',
                    'username' => 'yusuf.hakim',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '805',
                    'alamat' => 'Jl. Bahasa Inggris No. 35, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1988-11-12',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2015-07-15'
                ],
                [
                    'name' => 'Dewi Sartika, S.Pd, M.Pd',
                    'username' => 'dewi.sartika',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '806',
                    'alamat' => 'Jl. IPA No. 45, Jakarta',
                    'nip' => '19790912 200305 2 005',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1979-09-12',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2003-05-10'
                ],
                [
                    'name' => 'Abdullah Rahman, S.Pd',
                    'username' => 'abdullah.rahman',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '807',
                    'alamat' => 'Jl. IPS No. 55, Jakarta',
                    'nip' => '19830725 200901 1 006',
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1983-07-25',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2009-01-15'
                ],
                [
                    'name' => 'Khadijah Ummu Kulsum, S.Pd.I',
                    'username' => 'khadijah.kulsum',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '808',
                    'alamat' => 'Jl. PAI No. 65, Jakarta',
                    'nip' => '19810408 200604 2 007',
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1981-04-08',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2006-04-12'
                ],
                [
                    'name' => 'Umar Farouk, S.Pd',
                    'username' => 'umar.farouk',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '809',
                    'alamat' => 'Jl. PKn No. 75, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1987-02-28',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'GTT',
                    'tanggal_masuk' => '2017-08-01'
                ],
                [
                    'name' => 'Aisyah Rahmawati, S.Pd',
                    'username' => 'aisyah.rahmawati',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '810',
                    'alamat' => 'Jl. Seni Budaya No. 85, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1990-06-15',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2018-01-10'
                ],
                [
                    'name' => 'Hadi Wijaya, S.Pd',
                    'username' => 'hadi.wijaya',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '811',
                    'alamat' => 'Jl. PJOK No. 95, Jakarta',
                    'nip' => '19840330 201205 1 008',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1984-03-30',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2012-05-15'
                ]
            ];
        } else { // MA
            return [
                [
                    'name' => 'Prof. Dr. H. Muhammad Ali, M.A',
                    'username' => 'muhammad.ali',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '901',
                    'alamat' => 'Jl. Profesor No. 1, Jakarta',
                    'nip' => '19701215 199603 1 001',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1970-12-15',
                    'pendidikan' => 'S3',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '1996-03-01'
                ],
                [
                    'name' => 'Dr. Hj. Fatimah Maryam, M.Pd',
                    'username' => 'fatimah.maryam',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '902',
                    'alamat' => 'Jl. Wakil Rektor No. 2, Jakarta',
                    'nip' => '19731108 199801 2 002',
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1973-11-08',
                    'pendidikan' => 'S3',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '1998-01-15'
                ],
                [
                    'name' => 'Ahmad Zaki, S.Pd, M.Si',
                    'username' => 'ahmad.zaki',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '903',
                    'alamat' => 'Jl. Matematika Lanjut No. 10, Jakarta',
                    'nip' => '19760520 200003 1 003',
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1976-05-20',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2000-03-10'
                ],
                [
                    'name' => 'Siti Hajar, S.Pd, M.Pd',
                    'username' => 'siti.hajar',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '904',
                    'alamat' => 'Jl. Fisika No. 20, Jakarta',
                    'nip' => '19800625 200404 2 004',
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1980-06-25',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2004-04-15'
                ],
                [
                    'name' => 'Muhammad Ihsan, S.Pd, M.Si',
                    'username' => 'muhammad.ihsan',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '905',
                    'alamat' => 'Jl. Kimia No. 30, Jakarta',
                    'nip' => '19770918 200205 1 005',
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1977-09-18',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2002-05-20'
                ],
                [
                    'name' => 'Nur Azizah, S.Pd, M.Pd',
                    'username' => 'nur.azizah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '906',
                    'alamat' => 'Jl. Biologi No. 40, Jakarta',
                    'nip' => '19821012 200601 2 006',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1982-10-12',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2006-01-10'
                ],
                [
                    'name' => 'Abdullah Aziz, S.Pd, M.Pd',
                    'username' => 'abdullah.aziz',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '907',
                    'alamat' => 'Jl. Geografi No. 50, Jakarta',
                    'nip' => '19790315 200503 1 007',
                    'tempat_lahir' => 'Bogor',
                    'tanggal_lahir' => '1979-03-15',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2005-03-12'
                ],
                [
                    'name' => 'Khadijah Zainab, S.Pd',
                    'username' => 'khadijah.zainab',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '908',
                    'alamat' => 'Jl. Sejarah No. 60, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Bekasi',
                    'tanggal_lahir' => '1985-07-30',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'Honorer',
                    'tanggal_masuk' => '2012-08-15'
                ],
                [
                    'name' => 'Yusuf Ibrahim, S.Pd, M.Pd',
                    'username' => 'yusuf.ibrahim',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '909',
                    'alamat' => 'Jl. Ekonomi No. 70, Jakarta',
                    'nip' => '19781125 200401 1 008',
                    'tempat_lahir' => 'Tangerang',
                    'tanggal_lahir' => '1978-11-25',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2004-01-20'
                ],
                [
                    'name' => 'Aisyah Fatimah, S.Pd',
                    'username' => 'aisyah.fatimah',
                    'jenis_kelamin' => 'P',
                    'phone' => $phoneBase . '910',
                    'alamat' => 'Jl. Sosiologi No. 80, Jakarta',
                    'nip' => null,
                    'tempat_lahir' => 'Depok',
                    'tanggal_lahir' => '1987-04-18',
                    'pendidikan' => 'S1',
                    'status_pegawai' => 'GTT',
                    'tanggal_masuk' => '2015-09-01'
                ],
                [
                    'name' => 'Hasan Abdullah, S.Pd.I, M.A',
                    'username' => 'hasan.abdullah',
                    'jenis_kelamin' => 'L',
                    'phone' => $phoneBase . '911',
                    'alamat' => 'Jl. Bahasa Arab No. 90, Jakarta',
                    'nip' => '19741010 200002 1 009',
                    'tempat_lahir' => 'Jakarta',
                    'tanggal_lahir' => '1974-10-10',
                    'pendidikan' => 'S2',
                    'status_pegawai' => 'PNS',
                    'tanggal_masuk' => '2000-02-15'
                ]
            ];
        }
    }

    private function createMataPelajaranForLembaga($lembaga)
    {
        $mataPelajaranData = [];
        
        if ($lembaga->jenis === 'MI') {
            $mataPelajaranData = [
                ['nama' => 'Pendidikan Agama Islam', 'kode' => 'PAI', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Matematika', 'kode' => 'MTK', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Ilmu Pengetahuan Alam', 'kode' => 'IPA', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Ilmu Pengetahuan Sosial', 'kode' => 'IPS', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Seni Budaya dan Prakarya', 'kode' => 'SBP', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Pendidikan Jasmani Olahraga dan Kesehatan', 'kode' => 'PJOK', 'kelompok' => 'Wajib', 'tingkat' => 1],
                ['nama' => 'Bahasa Arab', 'kode' => 'ARAB', 'kelompok' => 'Muatan Lokal', 'tingkat' => 1],
                ['nama' => 'Akidah Akhlak', 'kode' => 'AA', 'kelompok' => 'Muatan Lokal', 'tingkat' => 1],
                ['nama' => 'Fiqih', 'kode' => 'FQH', 'kelompok' => 'Muatan Lokal', 'tingkat' => 1],
                ['nama' => 'Sejarah Kebudayaan Islam', 'kode' => 'SKI', 'kelompok' => 'Muatan Lokal', 'tingkat' => 1]
            ];
        } elseif ($lembaga->jenis === 'MTs') {
            $mataPelajaranData = [
                ['nama' => 'Pendidikan Agama Islam', 'kode' => 'PAI', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'kode' => 'PKN', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Bahasa Inggris', 'kode' => 'BING', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Matematika', 'kode' => 'MTK', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Ilmu Pengetahuan Alam', 'kode' => 'IPA', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Ilmu Pengetahuan Sosial', 'kode' => 'IPS', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Seni Budaya', 'kode' => 'SBD', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Pendidikan Jasmani Olahraga dan Kesehatan', 'kode' => 'PJOK', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Prakarya', 'kode' => 'PKY', 'kelompok' => 'Wajib', 'tingkat' => 7],
                ['nama' => 'Bahasa Arab', 'kode' => 'ARAB', 'kelompok' => 'Muatan Lokal', 'tingkat' => 7]
            ];
        } else { // MA
            $mataPelajaranData = [
                ['nama' => 'Pendidikan Agama Islam', 'kode' => 'PAI', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'kode' => 'PKN', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Bahasa Indonesia', 'kode' => 'BIND', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Bahasa Inggris', 'kode' => 'BING', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Matematika', 'kode' => 'MTK', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Fisika', 'kode' => 'FIS', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Kimia', 'kode' => 'KIM', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Biologi', 'kode' => 'BIO', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Geografi', 'kode' => 'GEO', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Sejarah Indonesia', 'kode' => 'SEIND', 'kelompok' => 'Wajib', 'tingkat' => 10],
                ['nama' => 'Ekonomi', 'kode' => 'EKO', 'kelompok' => 'Pilihan', 'tingkat' => 10],
                ['nama' => 'Sosiologi', 'kode' => 'SOS', 'kelompok' => 'Pilihan', 'tingkat' => 10],
                ['nama' => 'Bahasa Arab', 'kode' => 'ARAB', 'kelompok' => 'Muatan Lokal', 'tingkat' => 10]
            ];
        }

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

        if ($mataPelajaranCount > 0) {
            $this->command->info("Created {$mataPelajaranCount} mata pelajaran for {$lembaga->nama}");
        }
    }

    private function createKelasForLembaga($lembaga, $tahunAjaran)
    {
        $kelasData = [];
        
        if ($lembaga->jenis === 'MI') {
            $kelasData = [
                ['nama' => '1A', 'tingkat' => 1, 'kapasitas' => 25],
                ['nama' => '1B', 'tingkat' => 1, 'kapasitas' => 24],
                ['nama' => '2A', 'tingkat' => 2, 'kapasitas' => 26],
                ['nama' => '2B', 'tingkat' => 2, 'kapasitas' => 25],
                ['nama' => '3A', 'tingkat' => 3, 'kapasitas' => 27],
                ['nama' => '3B', 'tingkat' => 3, 'kapasitas' => 26],
                ['nama' => '4A', 'tingkat' => 4, 'kapasitas' => 28],
                ['nama' => '4B', 'tingkat' => 4, 'kapasitas' => 27],
                ['nama' => '5A', 'tingkat' => 5, 'kapasitas' => 24],
                ['nama' => '5B', 'tingkat' => 5, 'kapasitas' => 25],
                ['nama' => '6A', 'tingkat' => 6, 'kapasitas' => 23],
                ['nama' => '6B', 'tingkat' => 6, 'kapasitas' => 24]
            ];
        } elseif ($lembaga->jenis === 'MTs') {
            $kelasData = [
                ['nama' => '7A', 'tingkat' => 7, 'kapasitas' => 32],
                ['nama' => '7B', 'tingkat' => 7, 'kapasitas' => 30],
                ['nama' => '7C', 'tingkat' => 7, 'kapasitas' => 31],
                ['nama' => '8A', 'tingkat' => 8, 'kapasitas' => 28],
                ['nama' => '8B', 'tingkat' => 8, 'kapasitas' => 29],
                ['nama' => '8C', 'tingkat' => 8, 'kapasitas' => 30],
                ['nama' => '9A', 'tingkat' => 9, 'kapasitas' => 25],
                ['nama' => '9B', 'tingkat' => 9, 'kapasitas' => 27],
                ['nama' => '9C', 'tingkat' => 9, 'kapasitas' => 26]
            ];
        } else { // MA
            $kelasData = [
                ['nama' => '10 IPA', 'tingkat' => 10, 'kapasitas' => 30, 'jurusan' => 'IPA'],
                ['nama' => '10 IPS', 'tingkat' => 10, 'kapasitas' => 28, 'jurusan' => 'IPS'],
                ['nama' => '11 IPA', 'tingkat' => 11, 'kapasitas' => 29, 'jurusan' => 'IPA'],
                ['nama' => '11 IPS', 'tingkat' => 11, 'kapasitas' => 27, 'jurusan' => 'IPS'],
                ['nama' => '12 IPA', 'tingkat' => 12, 'kapasitas' => 26, 'jurusan' => 'IPA'],
                ['nama' => '12 IPS', 'tingkat' => 12, 'kapasitas' => 25, 'jurusan' => 'IPS']
            ];
        }

        // Get some guru for wali kelas
        $guruList = User::guru()->where('lembaga_id', $lembaga->id)->get();

        $createdCount = 0;
        foreach ($kelasData as $index => $kelas) {
            if (!Kelas::where('nama', $kelas['nama'])->where('lembaga_id', $lembaga->id)->exists()) {
                $waliKelas = $guruList->get($index % $guruList->count());
                
                Kelas::create([
                    'nama' => $kelas['nama'],
                    'tingkat' => $kelas['tingkat'],
                    'jurusan' => $kelas['jurusan'] ?? null,
                    'wali_kelas_id' => $waliKelas && isset($waliKelas->guru) ? $waliKelas->guru->id : null,
                    'lembaga_id' => $lembaga->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'kapasitas' => $kelas['kapasitas'],
                    'status' => true
                ]);
                $createdCount++;
            }
        }

        if ($createdCount > 0) {
            $this->command->info("Created {$createdCount} kelas for {$lembaga->nama}");
        }
    }
}
