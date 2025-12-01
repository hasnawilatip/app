<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Sample Data Seeder...');
        
        // Get all lembaga
        $lembagas = DB::table('lembaga')->get();
        
        if ($lembagas->isEmpty()) {
            $this->command->warn('❌ No lembaga found. Please run LembagaSeeder first.');
            return;
        }

        foreach ($lembagas as $lembaga) {
            $this->command->info("📚 Creating sample data for: {$lembaga->nama}");
            
            // Create sample data for each lembaga
            $this->createTahunAjaran($lembaga);
            $this->createKelas($lembaga);
            $this->createMataPelajaran($lembaga);
            $this->createGuru($lembaga);
            $this->createWaliMurid($lembaga);
            $this->createSiswa($lembaga);
        }
        
        $this->command->info('✅ Sample Data Seeder completed successfully!');
    }

    private function createTahunAjaran($lembaga)
    {
        $tahunAjarans = [
            [
                'nama' => '2024/2025',
                'tanggal_mulai' => '2024-07-15',
                'tanggal_selesai' => '2025-06-30',
                'is_active' => 1,
            ],
            [
                'nama' => '2025/2026',
                'tanggal_mulai' => '2025-07-15',
                'tanggal_selesai' => '2026-06-30',
                'is_active' => 0,
            ]
        ];

        foreach ($tahunAjarans as $tahun) {
            DB::table('tahun_ajaran')->updateOrInsert(
                [
                    'lembaga_id' => $lembaga->id,
                    'nama' => $tahun['nama']
                ],
                array_merge($tahun, [
                    'lembaga_id' => $lembaga->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );
        }
    }

    private function createKelas($lembaga)
    {
        // Get active tahun ajaran
        $tahunAjaran = DB::table('tahun_ajaran')
            ->where('lembaga_id', $lembaga->id)
            ->where('is_active', 1)
            ->first();

        if (!$tahunAjaran) {
            $this->command->warn("No active tahun ajaran found for {$lembaga->nama}");
            return;
        }

        $kelasData = [
            // Kelas 7
            ['tingkat' => 7, 'nama_kelas' => 'A', 'kapasitas' => 32],
            ['tingkat' => 7, 'nama_kelas' => 'B', 'kapasitas' => 30],
            ['tingkat' => 7, 'nama_kelas' => 'C', 'kapasitas' => 28],
            
            // Kelas 8
            ['tingkat' => 8, 'nama_kelas' => 'A', 'kapasitas' => 30],
            ['tingkat' => 8, 'nama_kelas' => 'B', 'kapasitas' => 29],
            ['tingkat' => 8, 'nama_kelas' => 'C', 'kapasitas' => 31],
            
            // Kelas 9
            ['tingkat' => 9, 'nama_kelas' => 'A', 'kapasitas' => 28],
            ['tingkat' => 9, 'nama_kelas' => 'B', 'kapasitas' => 27],
            ['tingkat' => 9, 'nama_kelas' => 'C', 'kapasitas' => 29],
        ];

        foreach ($kelasData as $kelas) {
            DB::table('kelas')->updateOrInsert(
                [
                    'lembaga_id' => $lembaga->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tingkat' => $kelas['tingkat'],
                    'nama' => $kelas['nama_kelas']
                ],
                [
                    'lembaga_id' => $lembaga->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tingkat' => $kelas['tingkat'],
                    'nama' => $kelas['nama_kelas'],
                    'kapasitas' => $kelas['kapasitas'],
                    'wali_kelas_id' => null, // Will be assigned when guru are created
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }

    private function createMataPelajaran($lembaga)
    {
        $mataPelajaranData = [
            // Mata Pelajaran Wajib
            ['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'jam_per_minggu' => 3],
            ['kode' => 'PKN', 'nama' => 'Pendidikan Kewarganegaraan', 'jam_per_minggu' => 3],
            ['kode' => 'BI', 'nama' => 'Bahasa Indonesia', 'jam_per_minggu' => 6],
            ['kode' => 'MTK', 'nama' => 'Matematika', 'jam_per_minggu' => 5],
            ['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'jam_per_minggu' => 5],
            ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial', 'jam_per_minggu' => 4],
            ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'jam_per_minggu' => 4],
            
            // Mata Pelajaran Muatan Lokal
            ['kode' => 'AR', 'nama' => 'Bahasa Arab', 'jam_per_minggu' => 2],
            ['kode' => 'QH', 'nama' => "Qur'an Hadits", 'jam_per_minggu' => 2],
            ['kode' => 'AQ', 'nama' => 'Akidah Akhlaq', 'jam_per_minggu' => 2],
            ['kode' => 'FQ', 'nama' => 'Fiqh', 'jam_per_minggu' => 2],
            ['kode' => 'SKI', 'nama' => 'Sejarah Kebudayaan Islam', 'jam_per_minggu' => 2],
            
            // Mata Pelajaran Pengembangan Diri
            ['kode' => 'PJOK', 'nama' => 'Pendidikan Jasmani dan Kesehatan', 'jam_per_minggu' => 3],
            ['kode' => 'SBK', 'nama' => 'Seni Budaya', 'jam_per_minggu' => 2],
            ['kode' => 'PKK', 'nama' => 'Prakarya dan Kewirausahaan', 'jam_per_minggu' => 2],
            ['kode' => 'TIK', 'nama' => 'Teknologi Informasi dan Komunikasi', 'jam_per_minggu' => 2],
        ];

        foreach ($mataPelajaranData as $mapel) {
            DB::table('mata_pelajarans')->updateOrInsert(
                [
                    'lembaga_id' => $lembaga->id,
                    'kode' => $mapel['kode']
                ],
                array_merge($mapel, [
                    'lembaga_id' => $lembaga->id,
                    'deskripsi' => "Mata pelajaran {$mapel['nama']} untuk tingkat SMP/MTs",
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );
        }
    }

    private function createGuru($lembaga)
    {
        $baseNips = [
            '1968010119900310',
            '1972051519960320',
            '1980030219980310',
            '1975081219930320',
            '1965121519891230',
            '1970040819940410',
            '1977111019990550',
            '1983090219820660'
        ];

        $guruData = [
            [
                'nama_lengkap' => 'Dr. Ahmad Fauzi, M.Pd.I',
                'email' => 'ahmad.fauzi@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[0] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1968-01-01',
                'jenis_kelamin' => 'L',
                'phone' => '08123456789',
                'alamat' => 'Jl. Pendidikan No. 1, Jakarta',
                'jabatan' => 'Kepala Sekolah',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'PAI'
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza, S.Pd',
                'email' => 'siti.nurhaliza@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[1] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1972-05-15',
                'jenis_kelamin' => 'P',
                'phone' => '08234567890',
                'alamat' => 'Jl. Guru No. 2, Bandung',
                'jabatan' => 'Guru Kelas',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'BI'
            ],
            [
                'nama_lengkap' => 'Muhammad Yusuf, S.Pd',
                'email' => 'muhammad.yusuf@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[2] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1980-03-02',
                'jenis_kelamin' => 'L',
                'phone' => '08345678901',
                'alamat' => 'Jl. Guru No. 3, Surabaya',
                'jabatan' => 'Guru Mata Pelajaran',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'MTK'
            ],
            [
                'nama_lengkap' => 'Fatimah Zahra, S.Pd.I',
                'email' => 'fatimah.zahra@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[3] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1975-08-12',
                'jenis_kelamin' => 'P',
                'phone' => '08456789012',
                'alamat' => 'Jl. Guru No. 4, Yogyakarta',
                'jabatan' => 'Guru Mata Pelajaran',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'IPA'
            ],
            [
                'nama_lengkap' => 'H. Abdul Rahman, M.Pd',
                'email' => 'abdul.rahman@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[4] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1965-12-15',
                'jenis_kelamin' => 'L',
                'phone' => '08567890123',
                'alamat' => 'Jl. Guru No. 5, Medan',
                'jabatan' => 'Wakil Kepala Sekolah',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'IPS'
            ],
            [
                'nama_lengkap' => 'Khadijah Aini, S.Pd',
                'email' => 'khadijah.aini@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[5] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Makassar',
                'tanggal_lahir' => '1970-04-08',
                'jenis_kelamin' => 'P',
                'phone' => '08678901234',
                'alamat' => 'Jl. Guru No. 6, Makassar',
                'jabatan' => 'Guru Mata Pelajaran',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'BIG'
            ],
            [
                'nama_lengkap' => 'Usman Hakim, S.Ag',
                'email' => 'usman.hakim@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[6] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Solo',
                'tanggal_lahir' => '1977-11-10',
                'jenis_kelamin' => 'L',
                'phone' => '08789012345',
                'alamat' => 'Jl. Guru No. 7, Solo',
                'jabatan' => 'Guru Mata Pelajaran',
                'status_pegawai' => 'Non-PNS',
                'mata_pelajaran' => 'AR'
            ],
            [
                'nama_lengkap' => 'Zainab Salma, S.Pd',
                'email' => 'zainab.salma@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => $baseNips[7] . sprintf('%02d', $lembaga->id),
                'tempat_lahir' => 'Palembang',
                'tanggal_lahir' => '1983-09-02',
                'jenis_kelamin' => 'P',
                'phone' => '08890123456',
                'alamat' => 'Jl. Guru No. 8, Palembang',
                'jabatan' => 'Guru Mata Pelajaran',
                'status_pegawai' => 'Non-PNS',
                'mata_pelajaran' => 'PJOK'
            ]
        ];
                        ];

        foreach ($guruData as $index => $guru) {
            ],
            [
                'nama_lengkap' => 'Fatimah Azzahra, M.Pd',
                'email' => 'fatimah.azzahra@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => '198507101999032001',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1985-07-10',
                'jenis_kelamin' => 'P',
                'phone' => '08456789012',
                'alamat' => 'Jl. Sains No. 4, Yogyakarta',
                'jabatan' => 'Guru Mapel',
                'status_pegawai' => 'Honorer',
                'mata_pelajaran' => 'IPA'
            ],
            [
                'nama_lengkap' => 'Abdul Malik, S.Sos',
                'email' => 'abdul.malik@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => '199001152008011002',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1990-01-15',
                'jenis_kelamin' => 'L',
                'phone' => '08567890123',
                'alamat' => 'Jl. Sosial No. 5, Medan',
                'jabatan' => 'Guru Mapel',
                'status_pegawai' => 'GTT',
                'mata_pelajaran' => 'IPS'
            ],
            [
                'nama_lengkap' => 'Khadijah Rahman, S.Pd',
                'email' => 'khadijah.rahman@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => '198812251998031001',
                'tempat_lahir' => 'Makassar',
                'tanggal_lahir' => '1988-12-25',
                'jenis_kelamin' => 'P',
                'phone' => '08678901234',
                'alamat' => 'Jl. Bahasa No. 6, Makassar',
                'jabatan' => 'Guru Mapel',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'BIG'
            ],
            [
                'nama_lengkap' => 'Ustad Ibrahim Al-Farisi, Lc',
                'email' => 'ibrahim.alfarisi@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => '197609051995031001',
                'tempat_lahir' => 'Solo',
                'tanggal_lahir' => '1976-09-05',
                'jenis_kelamin' => 'L',
                'phone' => '08789012345',
                'alamat' => 'Jl. Arab No. 7, Solo',
                'jabatan' => 'Guru Mapel',
                'status_pegawai' => 'PNS',
                'mata_pelajaran' => 'AR'
            ],
            [
                'nama_lengkap' => 'Aisyah Muthmainnah, S.Ag',
                'email' => 'aisyah.muthmainnah@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nip' => '198204181999032002',
                'tempat_lahir' => 'Palembang',
                'tanggal_lahir' => '1982-04-18',
                'jenis_kelamin' => 'P',
                'phone' => '08890123456',
                'alamat' => 'Jl. Agama No. 8, Palembang',
                'jabatan' => 'Guru Mapel',
                'status_pegawai' => 'Honorer',
                'mata_pelajaran' => 'QH'
            ]
        ];

        foreach ($guruData as $index => $guru) {
            // Create user account first
            $userId = DB::table('users')->where('email', $guru['email'])->first()?->id;
            if (!$userId) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $guru['nama_lengkap'],
                    'email' => $guru['email'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'phone' => $guru['phone'],
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Create guru record
            $guruId = DB::table('guru')->updateOrInsert(
                [
                    'nip' => $guru['nip'],
                    'lembaga_id' => $lembaga->id
                ],
                [
                    'user_id' => $userId,
                    'lembaga_id' => $lembaga->id,
                    'nama' => $guru['nama_lengkap'],
                    'nip' => $guru['nip'],
                    'tempat_lahir' => $guru['tempat_lahir'],
                    'tanggal_lahir' => $guru['tanggal_lahir'],
                    'jenis_kelamin' => $guru['jenis_kelamin'],
                    'alamat' => $guru['alamat'],
                    'phone' => $guru['phone'],
                    'email' => $guru['email'],
                    'jabatan' => $guru['jabatan'],
                    'status_kepegawaian' => $guru['status_pegawai'],
                    'status' => 'aktif',
                    'tanggal_masuk' => '2020-07-15',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            // Get the guru ID for wali kelas assignment
            $guruRecord = DB::table('guru')->where('nip', $guru['nip'])->where('lembaga_id', $lembaga->id)->first();
            $guruId = $guruRecord->id;

            // Assign user role
            DB::table('user_roles')->insert([
                'user_id' => $userId,
                'role_name' => 'guru',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);

                        // Assign as wali kelas for some classes - use userId instead of guruId
            if ($index < 3) { // Only first 3 guru become wali kelas
                DB::table('kelas')
                    ->where('lembaga_id', $lembaga->id)
                    ->where('tingkat', 7 + $index) // Assign to class 7, 8, 9
                    ->take(1)
                    ->update(['wali_kelas_id' => $userId]);
            }
        }
    }

    private function createWaliMurid($lembaga)
    {
        $waliMuridData = [
            [
                'nama' => 'H. Budi Santoso',
                'no_telp' => '08111111111',
                'email' => 'budi.santoso@gmail.com',
                'alamat' => 'Jl. Keluarga No. 1, Jakarta',
                'pekerjaan' => 'Wiraswasta',
                'penghasilan' => 'Rp 5.000.000 - Rp 10.000.000'
            ],
            [
                'nama' => 'Hj. Sari Dewi',
                'no_telp' => '08222222222',
                'email' => 'sari.dewi@gmail.com',
                'alamat' => 'Jl. Keluarga No. 2, Bandung',
                'pekerjaan' => 'Ibu Rumah Tangga',
                'penghasilan' => 'Rp 2.000.000 - Rp 5.000.000'
            ],
            [
                'nama' => 'Drs. Ahmad Rifai',
                'no_telp' => '08333333333',
                'email' => 'ahmad.rifai@gmail.com',
                'alamat' => 'Jl. Keluarga No. 3, Surabaya',
                'pekerjaan' => 'PNS',
                'penghasilan' => 'Rp 5.000.000 - Rp 10.000.000'
            ],
            [
                'nama' => 'Ibu Fatimah Sari',
                'no_telp' => '08444444444',
                'email' => 'fatimah.sari@gmail.com',
                'alamat' => 'Jl. Keluarga No. 4, Yogyakarta',
                'pekerjaan' => 'Guru',
                'penghasilan' => 'Rp 3.000.000 - Rp 5.000.000'
            ],
            [
                'nama' => 'Bapak Yusuf Habibie',
                'no_telp' => '08555555555',
                'email' => 'yusuf.habibie@gmail.com',
                'alamat' => 'Jl. Keluarga No. 5, Medan',
                'pekerjaan' => 'Dokter',
                'penghasilan' => 'Rp 10.000.000 - Rp 20.000.000'
            ],
            [
                'nama' => 'Ibu Khadijah Muthi',
                'no_telp' => '08666666666',
                'email' => 'khadijah.muthi@gmail.com',
                'alamat' => 'Jl. Keluarga No. 6, Makassar',
                'pekerjaan' => 'Perawat',
                'penghasilan' => 'Rp 3.000.000 - Rp 5.000.000'
            ],
            [
                'nama' => 'H. Ibrahim Malik',
                'no_telp' => '08777777777',
                'email' => 'ibrahim.malik@gmail.com',
                'alamat' => 'Jl. Keluarga No. 7, Solo',
                'pekerjaan' => 'Pengusaha',
                'penghasilan' => 'Rp 10.000.000 - Rp 20.000.000'
            ],
            [
                'nama' => 'Hj. Aisyah Rahman',
                'no_telp' => '08888888888',
                'email' => 'aisyah.rahman@gmail.com',
                'alamat' => 'Jl. Keluarga No. 8, Palembang',
                'pekerjaan' => 'Bidan',
                'penghasilan' => 'Rp 3.000.000 - Rp 5.000.000'
            ]
        ];

        foreach ($waliMuridData as $wali) {
            // Create user account first
            $userId = DB::table('users')->where('email', $wali['email'])->first()?->id;
            if (!$userId) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $wali['nama'],
                    'email' => $wali['email'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'phone' => $wali['no_telp'],
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::table('wali_murids')->updateOrInsert(
                [
                    'email' => $wali['email'],
                    'lembaga_id' => $lembaga->id
                ],
                array_merge($wali, [
                    'user_id' => $userId,
                    'lembaga_id' => $lembaga->id,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );
        }
    }

    private function createSiswa($lembaga)
    {
        // Get available classes
        $kelasIds = DB::table('kelas')->where('lembaga_id', $lembaga->id)->pluck('id')->toArray();
        $waliMuridIds = DB::table('wali_murids')->where('lembaga_id', $lembaga->id)->pluck('id')->toArray();

        if (empty($kelasIds) || empty($waliMuridIds)) {
            $this->command->warn("No kelas or wali murid found for {$lembaga->nama}");
            return;
        }

        $siswaData = [
            [
                'nama' => 'Muhammad Ali Akbar',
                'email' => 'ali.akbar.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240001',
                'nisn' => '1234567890',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2009-05-15',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 1, Jakarta',
                'no_telp' => '08111000001',
                'nama_ayah' => 'H. Budi Santoso',
                'nama_ibu' => 'Hj. Sari Dewi',
                'pekerjaan_ayah' => 'Wiraswasta',
                'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                'penghasilan_ortu' => 'Rp 5.000.000 - Rp 10.000.000',
                'anak_ke' => 1,
                'jumlah_saudara' => 2
            ],
            [
                'nama' => 'Fatimah Azzahra Putri',
                'email' => 'fatimah.putri.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240002',
                'nisn' => '1234567891',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2009-03-20',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 2, Bandung',
                'no_telp' => '08222000002',
                'nama_ayah' => 'Drs. Ahmad Rifai',
                'nama_ibu' => 'Ibu Fatimah Sari',
                'pekerjaan_ayah' => 'PNS',
                'pekerjaan_ibu' => 'Guru',
                'penghasilan_ortu' => 'Rp 5.000.000 - Rp 10.000.000',
                'anak_ke' => 2,
                'jumlah_saudara' => 3
            ],
            [
                'nama' => 'Omar Faruq Hakim',
                'email' => 'omar.hakim.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240003',
                'nisn' => '1234567892',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2009-08-10',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 3, Surabaya',
                'no_telp' => '08333000003',
                'nama_ayah' => 'Bapak Yusuf Habibie',
                'nama_ibu' => 'Ibu Khadijah Muthi',
                'pekerjaan_ayah' => 'Dokter',
                'pekerjaan_ibu' => 'Perawat',
                'penghasilan_ortu' => 'Rp 10.000.000 - Rp 20.000.000',
                'anak_ke' => 1,
                'jumlah_saudara' => 1
            ],
            [
                'nama' => 'Siti Aisyah Rahmawati',
                'email' => 'siti.rahmawati.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240004',
                'nisn' => '1234567893',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2009-12-05',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 4, Yogyakarta',
                'no_telp' => '08444000004',
                'nama_ayah' => 'H. Ibrahim Malik',
                'nama_ibu' => 'Hj. Aisyah Rahman',
                'pekerjaan_ayah' => 'Pengusaha',
                'pekerjaan_ibu' => 'Bidan',
                'penghasilan_ortu' => 'Rp 10.000.000 - Rp 20.000.000',
                'anak_ke' => 3,
                'jumlah_saudara' => 4
            ],
            [
                'nama' => 'Muhammad Hasan Basri',
                'email' => 'hasan.basri.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240005',
                'nisn' => '1234567894',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '2008-11-22',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 5, Medan',
                'no_telp' => '08555000005',
                'nama_ayah' => 'H. Budi Santoso',
                'nama_ibu' => 'Hj. Sari Dewi',
                'pekerjaan_ayah' => 'Wiraswasta',
                'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                'penghasilan_ortu' => 'Rp 5.000.000 - Rp 10.000.000',
                'anak_ke' => 2,
                'jumlah_saudara' => 2
            ],
            [
                'nama' => 'Khadijah Maryam',
                'email' => 'khadijah.maryam.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240006',
                'nisn' => '1234567895',
                'tempat_lahir' => 'Makassar',
                'tanggal_lahir' => '2008-07-18',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 6, Makassar',
                'no_telp' => '08666000006',
                'nama_ayah' => 'Drs. Ahmad Rifai',
                'nama_ibu' => 'Ibu Fatimah Sari',
                'pekerjaan_ayah' => 'PNS',
                'pekerjaan_ibu' => 'Guru',
                'penghasilan_ortu' => 'Rp 5.000.000 - Rp 10.000.000',
                'anak_ke' => 1,
                'jumlah_saudara' => 3
            ],
            [
                'nama' => 'Ibrahim Khalil',
                'email' => 'ibrahim.khalil.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240007',
                'nisn' => '1234567896',
                'tempat_lahir' => 'Solo',
                'tanggal_lahir' => '2008-04-25',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 7, Solo',
                'no_telp' => '08777000007',
                'nama_ayah' => 'Bapak Yusuf Habibie',
                'nama_ibu' => 'Ibu Khadijah Muthi',
                'pekerjaan_ayah' => 'Dokter',
                'pekerjaan_ibu' => 'Perawat',
                'penghasilan_ortu' => 'Rp 10.000.000 - Rp 20.000.000',
                'anak_ke' => 1,
                'jumlah_saudara' => 1
            ],
            [
                'nama' => 'Zainab Fatimah',
                'email' => 'zainab.fatimah.student@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id',
                'nis' => '20240008',
                'nisn' => '1234567897',
                'tempat_lahir' => 'Palembang',
                'tanggal_lahir' => '2008-09-12',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'alamat' => 'Jl. Siswa No. 8, Palembang',
                'no_telp' => '08888000008',
                'nama_ayah' => 'H. Ibrahim Malik',
                'nama_ibu' => 'Hj. Aisyah Rahman',
                'pekerjaan_ayah' => 'Pengusaha',
                'pekerjaan_ibu' => 'Bidan',
                'penghasilan_ortu' => 'Rp 10.000.000 - Rp 20.000.000',
                'anak_ke' => 2,
                'jumlah_saudara' => 4
            ]
        ];

        foreach ($siswaData as $index => $siswa) {
            // Create user account first
            $userId = DB::table('users')->where('email', $siswa['email'])->first()?->id;
            if (!$userId) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $siswa['nama'],
                    'email' => $siswa['email'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'phone' => $siswa['no_telp'],
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Assign random class and wali murid
            $kelasId = $kelasIds[array_rand($kelasIds)];
            $waliId = $waliMuridIds[array_rand($waliMuridIds)];

            // Create siswa record
            DB::table('siswas')->insert([
                'user_id' => $userId,
                'lembaga_id' => $lembaga->id,
                'wali_id' => $waliId,
                'kelas_id' => $kelasId,
                'nama' => $siswa['nama'],
                'nis' => $siswa['nis'],
                'nisn' => $siswa['nisn'],
                'tempat_lahir' => $siswa['tempat_lahir'],
                'tanggal_lahir' => $siswa['tanggal_lahir'],
                'jenis_kelamin' => $siswa['jenis_kelamin'],
                'agama' => $siswa['agama'],
                'alamat' => $siswa['alamat'],
                'no_telp' => $siswa['no_telp'],
                'email' => $siswa['email'],
                'nama_ayah' => $siswa['nama_ayah'],
                'nama_ibu' => $siswa['nama_ibu'],
                'pekerjaan_ayah' => $siswa['pekerjaan_ayah'],
                'pekerjaan_ibu' => $siswa['pekerjaan_ibu'],
                'penghasilan_ortu' => $siswa['penghasilan_ortu'],
                'anak_ke' => $siswa['anak_ke'],
                'jumlah_saudara' => $siswa['jumlah_saudara'],
                'tanggal_masuk' => '2024-07-15',
                'status_aktif' => true,
                'wali_status' => rand(0, 1) ? 'Ayah Kandung' : 'Ibu Kandung',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Assign user role
            DB::table('user_roles')->insert([
                'user_id' => $userId,
                'role_name' => 'siswa',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
