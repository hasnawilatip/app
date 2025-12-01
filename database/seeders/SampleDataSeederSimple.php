<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SampleDataSeederSimple extends Seeder
{
    public function run()
    {
        $this->command->info('🚀 Starting Simple Sample Data Seeder...');
        
        $lembagas = DB::table('lembaga')->get();
        
        foreach ($lembagas as $lembaga) {
            $this->command->info("📚 Creating sample data for: {$lembaga->nama}");
            
            // Create tahun ajaran
            $tahunAjaranId = DB::table('tahun_ajaran')->updateOrInsert(
                ['lembaga_id' => $lembaga->id, 'nama' => '2024/2025'],
                [
                    'lembaga_id' => $lembaga->id,
                    'nama' => '2024/2025',
                    'tanggal_mulai' => '2024-07-15',
                    'tanggal_selesai' => '2025-06-30',
                    'is_active' => 1,
                    'keterangan' => 'Tahun Ajaran Aktif',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
            
            $tahunAjaran = DB::table('tahun_ajaran')->where('lembaga_id', $lembaga->id)->where('nama', '2024/2025')->first();

            // Create kelas
            $kelasData = [
                ['tingkat' => 7, 'nama' => 'A', 'kapasitas' => 30],
                ['tingkat' => 7, 'nama' => 'B', 'kapasitas' => 28],
                ['tingkat' => 8, 'nama' => 'A', 'kapasitas' => 32],
                ['tingkat' => 8, 'nama' => 'B', 'kapasitas' => 29],
                ['tingkat' => 9, 'nama' => 'A', 'kapasitas' => 28],
            ];

            foreach ($kelasData as $kelas) {
                DB::table('kelas')->updateOrInsert(
                    [
                        'lembaga_id' => $lembaga->id,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tingkat' => $kelas['tingkat'],
                        'nama' => $kelas['nama']
                    ],
                    [
                        'lembaga_id' => $lembaga->id,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tingkat' => $kelas['tingkat'],
                        'nama' => $kelas['nama'],
                        'nama_kelas' => $kelas['tingkat'] . $kelas['nama'],
                        'kapasitas' => $kelas['kapasitas'],
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            // Create mata pelajaran
            $mataPelajaranData = [
                ['kode' => 'PAI', 'nama' => 'Pendidikan Agama Islam', 'jam_per_minggu' => 3],
                ['kode' => 'PKN', 'nama' => 'Pendidikan Kewarganegaraan', 'jam_per_minggu' => 3],
                ['kode' => 'BI', 'nama' => 'Bahasa Indonesia', 'jam_per_minggu' => 6],
                ['kode' => 'MTK', 'nama' => 'Matematika', 'jam_per_minggu' => 5],
                ['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'jam_per_minggu' => 5],
                ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial', 'jam_per_minggu' => 4],
                ['kode' => 'BIG', 'nama' => 'Bahasa Inggris', 'jam_per_minggu' => 4],
                ['kode' => 'AR', 'nama' => 'Bahasa Arab', 'jam_per_minggu' => 2],
            ];

            foreach ($mataPelajaranData as $mapel) {
                DB::table('mata_pelajarans')->updateOrInsert(
                    [
                        'lembaga_id' => $lembaga->id,
                        'kode' => $mapel['kode']
                    ],
                    [
                        'lembaga_id' => $lembaga->id,
                        'kode' => $mapel['kode'],
                        'nama' => $mapel['nama'],
                        'deskripsi' => "Mata pelajaran {$mapel['nama']}",
                        'jam_per_minggu' => $mapel['jam_per_minggu'],
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            // Create guru (3 guru per lembaga)
            for ($i = 1; $i <= 3; $i++) {
                $nip = '1980010119800' . sprintf('%02d', $lembaga->id) . sprintf('%02d', $i);
                $email = 'guru' . $i . '@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id';
                
                // Create user
                $userId = DB::table('users')->where('email', $email)->first()?->id;
                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => 'Guru ' . $i . ' ' . $lembaga->nama,
                        'email' => $email,
                        'email_verified_at' => now(),
                        'password' => Hash::make('password'),
                        'phone' => '0812345678' . $i,
                        'status' => 'aktif',
                        'lembaga_id' => $lembaga->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                // Create guru
                DB::table('guru')->updateOrInsert(
                    ['nip' => $nip, 'lembaga_id' => $lembaga->id],
                    [
                        'user_id' => $userId,
                        'lembaga_id' => $lembaga->id,
                        'nama' => 'Guru ' . $i . ' ' . $lembaga->nama,
                        'nip' => $nip,
                        'tempat_lahir' => 'Jakarta',
                        'tanggal_lahir' => '1980-01-01',
                        'jenis_kelamin' => ($i % 2 == 1) ? 'L' : 'P',
                        'alamat' => 'Jl. Guru No. ' . $i,
                        'phone' => '0812345678' . $i,
                        'email' => $email,
                        'jabatan' => ($i == 1) ? 'Kepala Sekolah' : 'Guru',
                        'status_kepegawaian' => 'PNS',
                        'status' => 'aktif',
                        'tanggal_masuk' => '2020-07-15',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );

                // Assign user role
                DB::table('user_roles')->updateOrInsert(
                    ['user_id' => $userId, 'role_name' => 'guru'],
                    [
                        'user_id' => $userId,
                        'role_name' => 'guru',
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            // Create wali murid (3 wali per lembaga)
            for ($i = 1; $i <= 3; $i++) {
                $email = 'wali' . $i . '@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.gmail.com';
                
                // Create user for wali
                $userId = DB::table('users')->where('email', $email)->first()?->id;
                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => 'Wali Murid ' . $i . ' ' . $lembaga->nama,
                        'email' => $email,
                        'email_verified_at' => now(),
                        'password' => Hash::make('password'),
                        'phone' => '0813456789' . $i,
                        'status' => 'aktif',
                        'lembaga_id' => $lembaga->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                DB::table('wali_murids')->updateOrInsert(
                    ['email' => $email, 'lembaga_id' => $lembaga->id],
                    [
                        'user_id' => $userId,
                        'lembaga_id' => $lembaga->id,
                        'nama' => 'Wali Murid ' . $i . ' ' . $lembaga->nama,
                        'no_telp' => '0813456789' . $i,
                        'email' => $email,
                        'alamat' => 'Jl. Wali No. ' . $i,
                        'pekerjaan' => 'Wiraswasta',
                        'penghasilan' => 'Rp 3.000.000 - Rp 5.000.000',
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );

                // Assign user role
                DB::table('user_roles')->updateOrInsert(
                    ['user_id' => $userId, 'role_name' => 'wali_murid'],
                    [
                        'user_id' => $userId,
                        'role_name' => 'wali_murid',
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            // Create siswa (5 siswa per lembaga)
            $kelasIds = DB::table('kelas')->where('lembaga_id', $lembaga->id)->pluck('id')->toArray();
            $waliUserIds = DB::table('wali_murids')->where('lembaga_id', $lembaga->id)->pluck('user_id')->toArray();

            for ($i = 1; $i <= 5; $i++) {
                $nis = '2024' . sprintf('%02d', $lembaga->id) . sprintf('%03d', $i);
                $email = 'siswa' . $i . '@' . strtolower(str_replace(' ', '', $lembaga->nama)) . '.sch.id';
                
                // Create user
                $userId = DB::table('users')->where('email', $email)->first()?->id;
                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => 'Siswa ' . $i . ' ' . $lembaga->nama,
                        'email' => $email,
                        'email_verified_at' => now(),
                        'password' => Hash::make('password'),
                        'phone' => '0814567890' . $i,
                        'status' => 'aktif',
                        'lembaga_id' => $lembaga->id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                // Create siswa
                DB::table('siswas')->updateOrInsert(
                    ['nis' => $nis, 'lembaga_id' => $lembaga->id],
                    [
                        'user_id' => $userId,
                        'lembaga_id' => $lembaga->id,
                        'wali_id' => !empty($waliUserIds) ? $waliUserIds[array_rand($waliUserIds)] : null,
                        'kelas_id' => !empty($kelasIds) ? $kelasIds[array_rand($kelasIds)] : null,
                        'nama' => 'Siswa ' . $i . ' ' . $lembaga->nama,
                        'nis' => $nis,
                        'nisn' => '10240' . sprintf('%02d', $lembaga->id) . sprintf('%03d', $i),
                        'tempat_lahir' => 'Jakarta',
                        'tanggal_lahir' => '2009-01-01',
                        'jenis_kelamin' => ($i % 2 == 1) ? 'L' : 'P',
                        'agama' => 'Islam',
                        'alamat' => 'Jl. Siswa No. ' . $i,
                        'no_telp' => '0814567890' . $i,
                        'email' => $email,
                        'nama_ayah' => 'Ayah Siswa ' . $i,
                        'nama_ibu' => 'Ibu Siswa ' . $i,
                        'pekerjaan_ayah' => 'Pegawai',
                        'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                        'penghasilan_ortu' => 'Rp 3.000.000 - Rp 5.000.000',
                        'anak_ke' => $i,
                        'jumlah_saudara' => 2,
                        'tanggal_masuk' => '2024-07-15',
                        'status_aktif' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );

                // Assign user role
                DB::table('user_roles')->updateOrInsert(
                    ['user_id' => $userId, 'role_name' => 'siswa'],
                    [
                        'user_id' => $userId,
                        'role_name' => 'siswa',
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            $this->command->info("✅ Completed sample data for: {$lembaga->nama}");
        }

        $this->command->info('🎉 Simple Sample Data Seeder completed successfully!');
    }
}
