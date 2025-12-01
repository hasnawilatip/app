<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lembagas = Lembaga::with('kelas')->get();
        
        foreach ($lembagas as $lembaga) {
            $this->createSiswaForLembaga($lembaga);
        }
    }

    private function createSiswaForLembaga($lembaga)
    {
        $kelas = $lembaga->kelas;
        
        if ($kelas->isEmpty()) {
            $this->command->warn("No kelas found for {$lembaga->nama}. Skipping siswa creation.");
            return;
        }

        $siswaData = $this->getSiswaTemplatesByJenis($lembaga->jenis);
        $totalCreated = 0;
        
        foreach ($kelas as $kelasItem) {
            // Create 3-5 siswa per kelas
            $siswaPerKelas = rand(3, 5);
            
            for ($i = 0; $i < $siswaPerKelas; $i++) {
                if (empty($siswaData)) break;
                
                $template = array_shift($siswaData);
                if (!$template) break;
                
                // Check if siswa already exists
                if (Siswa::where('nis', $template['nis'])->exists()) {
                    continue;
                }

                // Create user for siswa (optional, for portal siswa)
                $email = strtolower(str_replace(' ', '.', $template['nama'])) . '@siswa.' . 
                         strtolower(str_replace([' ', '-'], '', $lembaga->nama)) . '.sch.id';
                
                $user = User::create([
                    'name' => $template['nama'],
                    'email' => $email,
                    'email_verified_at' => now(),
                    'password' => Hash::make('siswa123'),
                    'phone' => $template['phone'] ?? null,
                    'jenis_kelamin' => $template['jenis_kelamin'],
                    'alamat' => $template['alamat'],
                    'lembaga_id' => $lembaga->id,
                    'status' => true,
                    'remember_token' => Str::random(10),
                ]);

                // Create siswa record
                Siswa::create([
                    'user_id' => $user->id,
                    'kelas_id' => $kelasItem->id,
                    'nis' => $template['nis'],
                    'nisn' => $template['nisn'],
                    'nama' => $template['nama'],
                    'jenis_kelamin' => $template['jenis_kelamin'],
                    'tempat_lahir' => $template['tempat_lahir'],
                    'tanggal_lahir' => $template['tanggal_lahir'],
                    'alamat' => $template['alamat'],
                    'no_telp' => $template['phone'] ?? '',
                    'email' => $email,
                    'agama' => 'Islam',
                    'tanggal_masuk' => $template['tanggal_masuk'],
                    'status_aktif' => true,
                    'kelas' => $kelasItem->nama,
                    'jurusan' => $kelasItem->jurusan ?? ''
                ]);

                $totalCreated++;
            }
        }

        $this->command->info("Created {$totalCreated} siswa for {$lembaga->nama}");
    }

    private function getSiswaTemplatesByJenis($jenisLembaga)
    {
        $currentYear = date('Y');
        $phoneBase = '0812';
        
        if ($jenisLembaga === 'MI') {
            return [
                // Kelas 1
                ['nis' => '2024001001', 'nisn' => '0061234001', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2017-05-15', 'alamat' => 'Jl. Mawar No. 1', 'phone' => $phoneBase . '001001', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024001002', 'nisn' => '0061234002', 'nama' => 'Siti Aisyah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2017-08-20', 'alamat' => 'Jl. Melati No. 2', 'phone' => $phoneBase . '001002', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024001003', 'nisn' => '0061234003', 'nama' => 'Muhammad Rifki', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2017-03-10', 'alamat' => 'Jl. Dahlia No. 3', 'phone' => $phoneBase . '001003', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024001004', 'nisn' => '0061234004', 'nama' => 'Fatimah Zahra', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2017-11-25', 'alamat' => 'Jl. Anggrek No. 4', 'phone' => $phoneBase . '001004', 'tanggal_masuk' => '2024-07-15'],
                
                // Kelas 2
                ['nis' => '2023002001', 'nisn' => '0061234005', 'nama' => 'Abdullah Rahman', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2016-04-12', 'alamat' => 'Jl. Kenanga No. 5', 'phone' => $phoneBase . '002001', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023002002', 'nisn' => '0061234006', 'nama' => 'Khadijah Nur', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2016-09-18', 'alamat' => 'Jl. Seroja No. 6', 'phone' => $phoneBase . '002002', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023002003', 'nisn' => '0061234007', 'nama' => 'Yusuf Hakim', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2016-01-30', 'alamat' => 'Jl. Tulip No. 7', 'phone' => $phoneBase . '002003', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023002004', 'nisn' => '0061234008', 'nama' => 'Aisyah Salsabila', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2016-06-22', 'alamat' => 'Jl. Cempaka No. 8', 'phone' => $phoneBase . '002004', 'tanggal_masuk' => '2023-07-15'],
                
                // Kelas 3
                ['nis' => '2022003001', 'nisn' => '0061234009', 'nama' => 'Muhammad Akbar', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2015-02-14', 'alamat' => 'Jl. Flamboyan No. 9', 'phone' => $phoneBase . '003001', 'tanggal_masuk' => '2022-07-15'],
                ['nis' => '2022003002', 'nisn' => '0061234010', 'nama' => 'Nur Halimah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2015-07-28', 'alamat' => 'Jl. Bougenville No. 10', 'phone' => $phoneBase . '003002', 'tanggal_masuk' => '2022-07-15'],
                
                // Kelas 4
                ['nis' => '2021004001', 'nisn' => '0061234011', 'nama' => 'Ibrahim Khalil', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2014-12-05', 'alamat' => 'Jl. Kamboja No. 11', 'phone' => $phoneBase . '004001', 'tanggal_masuk' => '2021-07-15'],
                ['nis' => '2021004002', 'nisn' => '0061234012', 'nama' => 'Mariam Qonita', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2014-03-17', 'alamat' => 'Jl. Sakura No. 12', 'phone' => $phoneBase . '004002', 'tanggal_masuk' => '2021-07-15'],
                
                // Kelas 5
                ['nis' => '2020005001', 'nisn' => '0061234013', 'nama' => 'Hasan Basri', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2013-10-08', 'alamat' => 'Jl. Bugenvil No. 13', 'phone' => $phoneBase . '005001', 'tanggal_masuk' => '2020-07-15'],
                ['nis' => '2020005002', 'nisn' => '0061234014', 'nama' => 'Zainab Fatimah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2013-05-21', 'alamat' => 'Jl. Alamanda No. 14', 'phone' => $phoneBase . '005002', 'tanggal_masuk' => '2020-07-15'],
                
                // Kelas 6
                ['nis' => '2019006001', 'nisn' => '0061234015', 'nama' => 'Umar Farouk', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2012-08-13', 'alamat' => 'Jl. Azalea No. 15', 'phone' => $phoneBase . '006001', 'tanggal_masuk' => '2019-07-15'],
                ['nis' => '2019006002', 'nisn' => '0061234016', 'nama' => 'Aisha Rahmawati', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2012-11-26', 'alamat' => 'Jl. Gardenia No. 16', 'phone' => $phoneBase . '006002', 'tanggal_masuk' => '2019-07-15'],
            ];
        } elseif ($jenisLembaga === 'MTs') {
            return [
                // Kelas 7
                ['nis' => '2024007001', 'nisn' => '0071234001', 'nama' => 'Ahmad Zulkarnaen', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2011-04-15', 'alamat' => 'Jl. Pendidikan No. 17', 'phone' => $phoneBase . '007001', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024007002', 'nisn' => '0071234002', 'nama' => 'Siti Khadijah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2011-07-20', 'alamat' => 'Jl. Ilmu No. 18', 'phone' => $phoneBase . '007002', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024007003', 'nisn' => '0071234003', 'nama' => 'Muhammad Fadil', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2011-01-12', 'alamat' => 'Jl. Pengetahuan No. 19', 'phone' => $phoneBase . '007003', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024007004', 'nisn' => '0071234004', 'nama' => 'Fatimah Azzahra', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2011-09-25', 'alamat' => 'Jl. Hikmah No. 20', 'phone' => $phoneBase . '007004', 'tanggal_masuk' => '2024-07-15'],
                
                // Kelas 8
                ['nis' => '2023008001', 'nisn' => '0071234005', 'nama' => 'Abdullah Malik', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2010-03-08', 'alamat' => 'Jl. Barakah No. 21', 'phone' => $phoneBase . '008001', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023008002', 'nisn' => '0071234006', 'nama' => 'Khadijah Ummu Kulsum', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-06-18', 'alamat' => 'Jl. Berkah No. 22', 'phone' => $phoneBase . '008002', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023008003', 'nisn' => '0071234007', 'nama' => 'Yusuf Ibrahim', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2010-11-30', 'alamat' => 'Jl. Hidayah No. 23', 'phone' => $phoneBase . '008003', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023008004', 'nisn' => '0071234008', 'nama' => 'Aisyah Rahmawati', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2010-02-22', 'alamat' => 'Jl. Rahmat No. 24', 'phone' => $phoneBase . '008004', 'tanggal_masuk' => '2023-07-15'],
                
                // Kelas 9
                ['nis' => '2022009001', 'nisn' => '0071234009', 'nama' => 'Muhammad Ihsan', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2009-05-14', 'alamat' => 'Jl. Ihsan No. 25', 'phone' => $phoneBase . '009001', 'tanggal_masuk' => '2022-07-15'],
                ['nis' => '2022009002', 'nisn' => '0071234010', 'nama' => 'Nur Azizah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2009-08-28', 'alamat' => 'Jl. Azizah No. 26', 'phone' => $phoneBase . '009002', 'tanggal_masuk' => '2022-07-15'],
                
                // Additional students for more classes
                ['nis' => '2024007005', 'nisn' => '0071234011', 'nama' => 'Hasan Abdullah', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2011-12-05', 'alamat' => 'Jl. Abdullah No. 27', 'phone' => $phoneBase . '007005', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024007006', 'nisn' => '0071234012', 'nama' => 'Mariam Salsabila', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2011-03-17', 'alamat' => 'Jl. Salsabila No. 28', 'phone' => $phoneBase . '007006', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2023008005', 'nisn' => '0071234013', 'nama' => 'Ibrahim Hakim', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2010-10-08', 'alamat' => 'Jl. Hakim No. 29', 'phone' => $phoneBase . '008005', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023008006', 'nisn' => '0071234014', 'nama' => 'Zainab Qonita', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2010-05-21', 'alamat' => 'Jl. Qonita No. 30', 'phone' => $phoneBase . '008006', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2022009003', 'nisn' => '0071234015', 'nama' => 'Umar Bin Khattab', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2009-08-13', 'alamat' => 'Jl. Umar No. 31', 'phone' => $phoneBase . '009003', 'tanggal_masuk' => '2022-07-15'],
                ['nis' => '2022009004', 'nisn' => '0071234016', 'nama' => 'Aisyah Fatimah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2009-11-26', 'alamat' => 'Jl. Fatimah No. 32', 'phone' => $phoneBase . '009004', 'tanggal_masuk' => '2022-07-15'],
            ];
        } else { // MA
            return [
                // Kelas 10
                ['nis' => '2024010001', 'nisn' => '0081234001', 'nama' => 'Ahmad Zaki Mubarak', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-04-15', 'alamat' => 'Jl. Mubarak No. 33', 'phone' => $phoneBase . '010001', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024010002', 'nisn' => '0081234002', 'nama' => 'Siti Hajar Asmaul Husna', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2008-07-20', 'alamat' => 'Jl. Husna No. 34', 'phone' => $phoneBase . '010002', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024010003', 'nisn' => '0081234003', 'nama' => 'Muhammad Rizky Pratama', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2008-01-12', 'alamat' => 'Jl. Pratama No. 35', 'phone' => $phoneBase . '010003', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024010004', 'nisn' => '0081234004', 'nama' => 'Fatimah Az-Zahra Putri', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2008-09-25', 'alamat' => 'Jl. Putri No. 36', 'phone' => $phoneBase . '010004', 'tanggal_masuk' => '2024-07-15'],
                
                // Kelas 11
                ['nis' => '2023011001', 'nisn' => '0081234005', 'nama' => 'Abdullah Azzam Hakim', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2007-03-08', 'alamat' => 'Jl. Hakim No. 37', 'phone' => $phoneBase . '011001', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023011002', 'nisn' => '0081234006', 'nama' => 'Khadijah Aminah Zahra', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2007-06-18', 'alamat' => 'Jl. Zahra No. 38', 'phone' => $phoneBase . '011002', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023011003', 'nisn' => '0081234007', 'nama' => 'Yusuf Abdurrahman', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2007-11-30', 'alamat' => 'Jl. Rahman No. 39', 'phone' => $phoneBase . '011003', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023011004', 'nisn' => '0081234008', 'nama' => 'Aisyah Nabila Sari', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2007-02-22', 'alamat' => 'Jl. Sari No. 40', 'phone' => $phoneBase . '011004', 'tanggal_masuk' => '2023-07-15'],
                
                // Kelas 12
                ['nis' => '2022012001', 'nisn' => '0081234009', 'nama' => 'Muhammad Fathul Bari', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2006-05-14', 'alamat' => 'Jl. Bari No. 41', 'phone' => $phoneBase . '012001', 'tanggal_masuk' => '2022-07-15'],
                ['nis' => '2022012002', 'nisn' => '0081234010', 'nama' => 'Nur Azizah Rahmawati', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2006-08-28', 'alamat' => 'Jl. Rahmawati No. 42', 'phone' => $phoneBase . '012002', 'tanggal_masuk' => '2022-07-15'],
                
                // Additional students for IPS classes
                ['nis' => '2024010005', 'nisn' => '0081234011', 'nama' => 'Hasan Alwi Basri', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2008-12-05', 'alamat' => 'Jl. Basri No. 43', 'phone' => $phoneBase . '010005', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2024010006', 'nisn' => '0081234012', 'nama' => 'Mariam Qonita Sari', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bogor', 'tanggal_lahir' => '2008-03-17', 'alamat' => 'Jl. Qonita No. 44', 'phone' => $phoneBase . '010006', 'tanggal_masuk' => '2024-07-15'],
                ['nis' => '2023011005', 'nisn' => '0081234013', 'nama' => 'Ibrahim Khalil Gibran', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Depok', 'tanggal_lahir' => '2007-10-08', 'alamat' => 'Jl. Gibran No. 45', 'phone' => $phoneBase . '011005', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2023011006', 'nisn' => '0081234014', 'nama' => 'Zainab Khaira Ummah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Bekasi', 'tanggal_lahir' => '2007-05-21', 'alamat' => 'Jl. Ummah No. 46', 'phone' => $phoneBase . '011006', 'tanggal_masuk' => '2023-07-15'],
                ['nis' => '2022012003', 'nisn' => '0081234015', 'nama' => 'Umar Abdillah Farouk', 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Tangerang', 'tanggal_lahir' => '2006-08-13', 'alamat' => 'Jl. Farouk No. 47', 'phone' => $phoneBase . '012003', 'tanggal_masuk' => '2022-07-15'],
                ['nis' => '2022012004', 'nisn' => '0081234016', 'nama' => 'Aisyah Nurul Hikmah', 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2006-11-26', 'alamat' => 'Jl. Hikmah No. 48', 'phone' => $phoneBase . '012004', 'tanggal_masuk' => '2022-07-15'],
            ];
        }
    }
}
