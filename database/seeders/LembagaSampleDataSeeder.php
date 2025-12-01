<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LembagaSampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First create users for each guru
        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $users[] = [
                'name' => 'Guru ' . $i,
                'email' => 'guru' . $i . '@example.com',
                'password' => Hash::make('password'),
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('users')->insert($users);
        
        // Get the user IDs for the gurus that we just created
        $guruUsers = DB::table('users')
            ->where('lembaga_id', 1)
            ->where('email', 'like', 'guru%@example.com')
            ->orderBy('id')
            ->take(5)
            ->get();
        
        // Add sample guru for lembaga 1
        $guruData = [
            [
                'nama' => 'Ahmad Hidayat, S.Pd',
                'nip' => '197801012006041001',
                'user_id' => $guruUsers[0]->id,
                'email' => 'ahmad.hidayat@example.com',
                'phone' => '081234567890',
                'alamat' => 'Jl. Pendidikan No. 123',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1978-01-01',
                'tempat_lahir' => 'Jakarta',
                'status_kepegawaian' => 'PNS',
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => '2024-07-01',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Nurhaliza, S.Pd',
                'nip' => '198205152008012002',
                'user_id' => $guruUsers[1]->id,
                'email' => 'siti.nurhaliza@example.com',
                'phone' => '081234567891',
                'alamat' => 'Jl. Guru No. 456',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1982-05-15',
                'tempat_lahir' => 'Bandung',
                'status_kepegawaian' => 'PNS',
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => '2024-07-01',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Muhammad Yusuf, S.Pd.I',
                'nip' => '198507202010011003',
                'user_id' => $guruUsers[2]->id,
                'email' => 'muhammad.yusuf@example.com',
                'phone' => '081234567892',
                'alamat' => 'Jl. Pendidik No. 789',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1985-07-20',
                'tempat_lahir' => 'Yogyakarta',
                'status_kepegawaian' => 'Honorer',
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => '2024-07-01',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dewi Sartika, S.Pd',
                'nip' => '199003102015022004',
                'user_id' => $guruUsers[3]->id,
                'email' => 'dewi.sartika@example.com',
                'phone' => '081234567893',
                'alamat' => 'Jl. Pahlawan No. 321',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1990-03-10',
                'tempat_lahir' => 'Surabaya',
                'status_kepegawaian' => 'Honorer',
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => '2024-07-01',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso, S.Pd',
                'nip' => '198612252012011005',
                'user_id' => $guruUsers[4]->id,
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567894',
                'alamat' => 'Jl. Cendekia No. 654',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1986-12-25',
                'tempat_lahir' => 'Medan',
                'status_kepegawaian' => 'PNS',
                'pendidikan_terakhir' => 'S1',
                'tanggal_masuk' => '2024-07-01',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('guru')->insert($guruData);

        // Add sample mata pelajaran for lembaga 1
        $mataPelajaranData = [
            [
                'nama' => 'Matematika',
                'kode' => 'MTK',
                'deskripsi' => 'Mata pelajaran Matematika',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Bahasa Indonesia',
                'kode' => 'BI',
                'deskripsi' => 'Mata pelajaran Bahasa Indonesia',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pendidikan Agama Islam',
                'kode' => 'PAI',
                'deskripsi' => 'Mata pelajaran Pendidikan Agama Islam',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ilmu Pengetahuan Alam',
                'kode' => 'IPA',
                'deskripsi' => 'Mata pelajaran Ilmu Pengetahuan Alam',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ilmu Pengetahuan Sosial',
                'kode' => 'IPS',
                'deskripsi' => 'Mata pelajaran Ilmu Pengetahuan Sosial',
                'lembaga_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('mata_pelajarans')->insert($mataPelajaranData);

        // Add more siswa to reach better numbers
        $additionalSiswa = [];
        for ($i = 1; $i <= 30; $i++) {
            $additionalSiswa[] = [
                'nama' => 'Siswa Sample ' . $i,
                'nis' => '2024' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nisn' => '0' . (1000000000 + $i),
                'jenis_kelamin' => ($i % 2 == 0) ? 'P' : 'L',
                'tanggal_lahir' => '2010-' . str_pad(($i % 12) + 1, 2, '0', STR_PAD_LEFT) . '-' . str_pad(($i % 28) + 1, 2, '0', STR_PAD_LEFT),
                'tempat_lahir' => 'Jakarta',
                'alamat' => 'Jl. Sample No. ' . $i,
                'phone' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'tanggal_masuk' => '2024-07-01',
                'status_aktif' => true,
                'lembaga_id' => 1,
                'kelas_id' => (($i - 1) % 9) + 1, // Distribute across 9 classes
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('siswas')->insert($additionalSiswa);

        echo "Sample data telah ditambahkan:\n";
        echo "- 5 Guru untuk lembaga 1\n";
        echo "- 5 Mata Pelajaran untuk lembaga 1\n";
        echo "- 30 Siswa tambahan untuk lembaga 1\n";
    }
}
