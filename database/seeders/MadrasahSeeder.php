<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Yayasan;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\UserRole;
use App\Models\TahunAjaran;
use App\Models\Semester;
use Illuminate\Support\Facades\Hash;

class MadrasahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Yayasan
        $yayasan = Yayasan::create([
            'nama' => 'Yayasan Pendidikan Islam Al-Barokah',
            'alamat' => 'Jl. Raya Pendidikan No. 123, Kota Pendidikan',
            'phone' => '021-12345678',
            'email' => 'info@albarokah.ac.id',
            'visi' => 'Menjadi yayasan pendidikan Islam terdepan dalam mencetak generasi yang berakhlak mulia dan berprestasi.',
            'misi' => 'Menyelenggarakan pendidikan Islam yang berkualitas, mengembangkan potensi peserta didik secara optimal, dan membangun karakter Islami yang kuat.',
            'status' => true
        ]);

        // Create Lembaga
        $lembagaMI = Lembaga::create([
            'nama' => 'Al-Barokah',
            'jenis' => 'MI',
            'alamat' => 'Jl. Raya Pendidikan No. 123A, Kota Pendidikan',
            'phone' => '021-12345679',
            'email' => 'mi@albarokah.ac.id',
            'kepala_sekolah' => 'Dr. Ahmad Hidayat, S.Pd.I., M.Pd',
            'kode_lembaga' => 'MI001',
            'yayasan_id' => $yayasan->id,
            'status' => true
        ]);

        $lembagaMTs = Lembaga::create([
            'nama' => 'Al-Barokah',
            'jenis' => 'MTs',
            'alamat' => 'Jl. Raya Pendidikan No. 123B, Kota Pendidikan',
            'phone' => '021-12345680',
            'email' => 'mts@albarokah.ac.id',
            'kepala_sekolah' => 'Dr. Siti Aminah, S.Pd.I., M.Pd',
            'kode_lembaga' => 'MTS001',
            'yayasan_id' => $yayasan->id,
            'status' => true
        ]);

        $lembagaMA = Lembaga::create([
            'nama' => 'Al-Barokah',
            'jenis' => 'MA',
            'alamat' => 'Jl. Raya Pendidikan No. 123C, Kota Pendidikan',
            'phone' => '021-12345681',
            'email' => 'ma@albarokah.ac.id',
            'kepala_sekolah' => 'Dr. Muhammad Yusuf, S.Pd.I., M.Pd',
            'kode_lembaga' => 'MA001',
            'yayasan_id' => $yayasan->id,
            'status' => true
        ]);

        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@albarokah.ac.id',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Admin No. 1',
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $superAdmin->id,
            'role_name' => 'admin',
            'lembaga_id' => null,
            'is_active' => true
        ]);

        // Create Admin Lembaga for each institution
        $adminMI = User::create([
            'name' => 'Admin MI Al-Barokah',
            'email' => 'admin.mi@albarokah.ac.id',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. MI Admin No. 1',
            'lembaga_id' => $lembagaMI->id,
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $adminMI->id,
            'role_name' => 'admin_lembaga',
            'lembaga_id' => $lembagaMI->id,
            'is_active' => true
        ]);

        $adminMTs = User::create([
            'name' => 'Admin MTs Al-Barokah',
            'email' => 'admin.mts@albarokah.ac.id',
            'password' => Hash::make('password'),
            'phone' => '081234567892',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. MTs Admin No. 1',
            'lembaga_id' => $lembagaMTs->id,
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $adminMTs->id,
            'role_name' => 'admin_lembaga',
            'lembaga_id' => $lembagaMTs->id,
            'is_active' => true
        ]);

        $adminMA = User::create([
            'name' => 'Admin MA Al-Barokah',
            'email' => 'admin.ma@albarokah.ac.id',
            'password' => Hash::make('password'),
            'phone' => '081234567893',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. MA Admin No. 1',
            'lembaga_id' => $lembagaMA->id,
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $adminMA->id,
            'role_name' => 'admin_lembaga',
            'lembaga_id' => $lembagaMA->id,
            'is_active' => true
        ]);

        // Create sample Guru
        $guru1 = User::create([
            'name' => 'Ustadz Abdullah Rahman',
            'email' => 'guru1@albarokah.ac.id',
            'password' => Hash::make('password'),
            'phone' => '081234567894',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Guru No. 1',
            'lembaga_id' => $lembagaMI->id,
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $guru1->id,
            'role_name' => 'guru',
            'lembaga_id' => $lembagaMI->id,
            'is_active' => true
        ]);

        // Create sample Wali Murid
        $wali1 = User::create([
            'name' => 'Bapak Suryanto',
            'email' => 'wali1@example.com',
            'password' => Hash::make('password'),
            'phone' => '081234567895',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Wali No. 1',
            'status' => true
        ]);

        UserRole::create([
            'user_id' => $wali1->id,
            'role_name' => 'wali_murid',
            'lembaga_id' => $lembagaMI->id,
            'is_active' => true
        ]);

        // Create Tahun Ajaran
        $tahunAjaran = TahunAjaran::create([
            'nama' => '2024/2025',
            'tanggal_mulai' => '2024-07-15',
            'tanggal_selesai' => '2025-06-30',
            'is_active' => true
        ]);

        // Create Semester
        Semester::create([
            'nama' => 'Ganjil',
            'nomor' => 1,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'tanggal_mulai' => '2024-07-15',
            'tanggal_selesai' => '2024-12-31',
            'is_active' => true
        ]);

        Semester::create([
            'nama' => 'Genap',
            'nomor' => 2,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'tanggal_mulai' => '2025-01-01',
            'tanggal_selesai' => '2025-06-30',
            'is_active' => false
        ]);

        $this->command->info('Madrasah initial data seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Super Admin: admin@albarokah.ac.id / password');
        $this->command->info('Admin MI: admin.mi@albarokah.ac.id / password');
        $this->command->info('Admin MTs: admin.mts@albarokah.ac.id / password');
        $this->command->info('Admin MA: admin.ma@albarokah.ac.id / password');
        $this->command->info('Guru: guru1@albarokah.ac.id / password');
        $this->command->info('Wali Murid: wali1@example.com / password');
    }
}
