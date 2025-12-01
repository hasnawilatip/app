<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuickDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        echo "Adding sample data...\n";
        
        // Just add data directly using raw SQL to avoid complexity
        $result = DB::statement("
            INSERT INTO siswas (nama, nis, nisn, jurusan, kelas, jenis_kelamin, tanggal_lahir, tempat_lahir, alamat, no_telp, agama, tanggal_masuk, status_aktif, user_id, kelas_id, created_at, updated_at) 
            VALUES 
                ('Ahmad Budi', '20240031', '01000000031', 'IPA', 'X', 'L', '2010-01-01', 'Jakarta', 'Jl. Sample 1', '081234567890', 'Islam', '2024-07-01', 1, 1, 1, NOW(), NOW()),
                ('Siti Aisyah', '20240032', '01000000032', 'IPA', 'X', 'P', '2010-01-02', 'Jakarta', 'Jl. Sample 2', '081234567891', 'Islam', '2024-07-01', 1, 1, 2, NOW(), NOW()),
                ('Muhammad Rizki', '20240033', '01000000033', 'IPA', 'X', 'L', '2010-01-03', 'Jakarta', 'Jl. Sample 3', '081234567892', 'Islam', '2024-07-01', 1, 1, 3, NOW(), NOW()),
                ('Fatimah Zahra', '20240034', '01000000034', 'IPA', 'X', 'P', '2010-01-04', 'Jakarta', 'Jl. Sample 4', '081234567893', 'Islam', '2024-07-01', 1, 1, 4, NOW(), NOW()),
                ('Ali Rahman', '20240035', '01000000035', 'IPA', 'X', 'L', '2010-01-05', 'Jakarta', 'Jl. Sample 5', '081234567894', 'Islam', '2024-07-01', 1, 1, 5, NOW(), NOW()),
                ('Khadijah Umi', '20240036', '01000000036', 'IPA', 'X', 'P', '2010-01-06', 'Jakarta', 'Jl. Sample 6', '081234567895', 'Islam', '2024-07-01', 1, 1, 6, NOW(), NOW()),
                ('Umar Faruq', '20240037', '01000000037', 'IPA', 'X', 'L', '2010-01-07', 'Jakarta', 'Jl. Sample 7', '081234567896', 'Islam', '2024-07-01', 1, 1, 7, NOW(), NOW()),
                ('Aisha Ramadhani', '20240038', '01000000038', 'IPA', 'X', 'P', '2010-01-08', 'Jakarta', 'Jl. Sample 8', '081234567897', 'Islam', '2024-07-01', 1, 1, 8, NOW(), NOW()),
                ('Yusuf Ibrahim', '20240039', '01000000039', 'IPA', 'X', 'L', '2010-01-09', 'Jakarta', 'Jl. Sample 9', '081234567898', 'Islam', '2024-07-01', 1, 1, 9, NOW(), NOW()),
                ('Maryam Salma', '20240040', '01000000040', 'IPA', 'X', 'P', '2010-01-10', 'Jakarta', 'Jl. Sample 10', '081234567899', 'Islam', '2024-07-01', 1, 1, 1, NOW(), NOW())
        ");
        
        if ($result) {
            echo "10 Siswa tambahan telah ditambahkan untuk lembaga 1\n";
            
            // Verify data
            $totalSiswa = DB::table('siswas')->where('kelas_id', '<=', 9)->count();
            echo "Total siswa sekarang: {$totalSiswa}\n";
        } else {
            echo "Gagal menambahkan siswa\n";
        }
    }
}
