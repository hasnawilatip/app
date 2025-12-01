<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Guru;
use App\Models\Lembaga;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get first lembaga or create one if none exists
        $lembaga = Lembaga::first();
        if (!$lembaga) {
            // Create a sample lembaga first
            $lembaga = Lembaga::create([
                'nama' => 'MTs Al-Hikmah',
                'jenis' => 'MTs',
                'alamat' => 'Jl. Pendidikan No. 123, Jakarta',
                'phone' => '021-123456',
                'email' => 'info@alhikmah.sch.id',
                'kepala_sekolah' => 'Drs. H. Ahmad Suryanto, M.Pd',
                'kode_lembaga' => 'MTS001',
                'yayasan_id' => 1, // Assuming yayasan exists
                'status' => true
            ]);
        }

        $guruData = [
            [
                'name' => 'Ahmad Hidayat, S.Pd',
                'email' => 'ahmad.hidayat@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 45, Jakarta Timur',
                'nip' => '19850101 200901 1 001',
                'nuptk' => '1234567890123456',
                'jabatan' => 'Guru Matematika',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2009-01-15'
            ],
            [
                'name' => 'Siti Nurhaliza, S.Pd.I',
                'email' => 'siti.nurhaliza@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567891',
                'alamat' => 'Jl. Kebon Jeruk No. 78, Jakarta Barat',
                'nip' => '19880215 201103 2 002',
                'nuptk' => '2345678901234567',
                'jabatan' => 'Guru Bahasa Indonesia',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2011-03-01'
            ],
            [
                'name' => 'Muhammad Rizki, S.Pd',
                'email' => 'muhammad.rizki@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567892',
                'alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'nip' => '19900320 201505 1 003',
                'nuptk' => '3456789012345678',
                'jabatan' => 'Guru IPA',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2015-05-10'
            ],
            [
                'name' => 'Fatimah Az-Zahra, S.Pd',
                'email' => 'fatimah.azzahra@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567893',
                'alamat' => 'Jl. Pahlawan No. 56, Jakarta Selatan',
                'nip' => null,
                'nuptk' => '4567890123456789',
                'jabatan' => 'Guru Bahasa Inggris',
                'status_pegawai' => 'GTT',
                'tanggal_mulai_tugas' => '2018-07-15'
            ],
            [
                'name' => 'Abdullah Mahmud, S.Pd.I',
                'email' => 'abdullah.mahmud@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567894',
                'alamat' => 'Jl. Masjid Agung No. 89, Jakarta Utara',
                'nip' => '19870410 201001 1 004',
                'nuptk' => '5678901234567890',
                'jabatan' => 'Guru PAI',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2010-01-20'
            ],
            [
                'name' => 'Nur Khadijah, S.Pd',
                'email' => 'nur.khadijah@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567895',
                'alamat' => 'Jl. Cempaka No. 12, Jakarta Timur',
                'nip' => null,
                'nuptk' => '6789012345678901',
                'jabatan' => 'Guru IPS',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2019-08-01'
            ],
            [
                'name' => 'Hasan Basri, S.Pd',
                'email' => 'hasan.basri@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567896',
                'alamat' => 'Jl. Veteran No. 34, Jakarta Barat',
                'nip' => '19910525 201603 1 005',
                'nuptk' => '7890123456789012',
                'jabatan' => 'Guru Penjas',
                'status_pegawai' => 'GTY',
                'tanggal_mulai_tugas' => '2016-03-14'
            ],
            [
                'name' => 'Aisyah Rahmawati, S.Pd',
                'email' => 'aisyah.rahmawati@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567897',
                'alamat' => 'Jl. Melati No. 67, Jakarta Selatan',
                'nip' => null,
                'nuptk' => '8901234567890123',
                'jabatan' => 'Guru Seni Budaya',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2020-01-08'
            ],
            [
                'name' => 'Umar Farouk, S.Pd',
                'email' => 'umar.farouk@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567898',
                'alamat' => 'Jl. Diponegoro No. 90, Jakarta Pusat',
                'nip' => '19860630 200803 1 006',
                'nuptk' => '9012345678901234',
                'jabatan' => 'Guru PKn',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2008-03-25'
            ],
            [
                'name' => 'Khadijah Ummu Salamah, S.Pd',
                'email' => 'khadijah.salamah@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567899',
                'alamat' => 'Jl. Kartini No. 23, Jakarta Utara',
                'nip' => null,
                'nuptk' => '0123456789012345',
                'jabatan' => 'Guru Prakarya',
                'status_pegawai' => 'GTT',
                'tanggal_mulai_tugas' => '2021-07-12'
            ],
            [
                'name' => 'Yusuf Ibrahim, S.Kom',
                'email' => 'yusuf.ibrahim@alhikmah.sch.id',
                'jenis_kelamin' => 'L',
                'phone' => '081234567800',
                'alamat' => 'Jl. Teknologi No. 45, Jakarta Timur',
                'nip' => null,
                'nuptk' => '1234567890123457',
                'jabatan' => 'Guru TIK',
                'status_pegawai' => 'Honorer',
                'tanggal_mulai_tugas' => '2022-01-10'
            ],
            [
                'name' => 'Aminah Zahra, S.Pd',
                'email' => 'aminah.zahra@alhikmah.sch.id',
                'jenis_kelamin' => 'P',
                'phone' => '081234567801',
                'alamat' => 'Jl. Bunga Raya No. 78, Jakarta Barat',
                'nip' => '19930815 201704 2 007',
                'nuptk' => '2345678901234568',
                'jabatan' => 'Guru BK',
                'status_pegawai' => 'PNS',
                'tanggal_mulai_tugas' => '2017-04-03'
            ]
        ];

        foreach ($guruData as $index => $data) {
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
        }

        $this->command->info('12 guru sample data created successfully!');
    }
}
