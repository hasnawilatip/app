<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\UserRole;
use App\Models\Siswa;

class SampleGuruSiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        
        // Get all lembaga
        $lembagas = Lembaga::all();
        
        foreach ($lembagas as $lembaga) {
            echo "Creating sample data for Lembaga: {$lembaga->nama}\n";
            
            // Create 20 Guru for each lembaga
            $this->createGuru($lembaga, $faker);
            
            // Create 20 Siswa for each lembaga
            $this->createSiswa($lembaga, $faker);
        }
    }
    
    private function createGuru($lembaga, $faker)
    {
        echo "  Creating 20 Guru...\n";
        
        for ($i = 1; $i <= 20; $i++) {
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $faker->lastName();
            $name = $firstName . ' ' . $lastName;
            
            // Create user account
            $user = User::create([
                'name' => $name,
                'email' => $faker->unique()->email(),
                'password' => Hash::make('password123'),
                'lembaga_id' => $lembaga->id,
                'phone' => $faker->phoneNumber(),
                'alamat' => $faker->address(),
                'tanggal_lahir' => $faker->dateTimeBetween('-50 years', '-25 years')->format('Y-m-d'),
                'jenis_kelamin' => $gender === 'male' ? 'L' : 'P',
                'status' => true,
                'email_verified_at' => now(),
            ]);
            
            // Assign guru role
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => 'guru',
                'lembaga_id' => $lembaga->id,
                'is_active' => true,
            ]);
            
            echo "    ✅ Guru: {$name} ({$user->email})\n";
        }
    }
    
    private function createSiswa($lembaga, $faker)
    {
        echo "  Creating 20 Siswa...\n";
        
        // Get available kelas for this lembaga
        $kelasIds = Kelas::where('lembaga_id', $lembaga->id)->pluck('id')->toArray();
        
        if (empty($kelasIds)) {
            echo "    ⚠️  No kelas found for {$lembaga->nama}, skipping siswa creation\n";
            return;
        }
        
        for ($i = 1; $i <= 20; $i++) {
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $faker->lastName();
            $name = $firstName . ' ' . $lastName;
            
            // Create user account
            $user = User::create([
                'name' => $name,
                'email' => $faker->unique()->email(),
                'password' => Hash::make('password123'),
                'lembaga_id' => $lembaga->id,
                'phone' => $faker->phoneNumber(),
                'alamat' => $faker->address(),
                'tanggal_lahir' => $faker->dateTimeBetween('-18 years', '-6 years')->format('Y-m-d'),
                'jenis_kelamin' => $gender === 'male' ? 'L' : 'P',
                'status' => true,
                'email_verified_at' => now(),
            ]);
            
            // Assign siswa role
            UserRole::create([
                'user_id' => $user->id,
                'role_name' => 'siswa',
                'lembaga_id' => $lembaga->id,
                'is_active' => true,
            ]);
            
            // Create siswa record
            $randomSuffix = $faker->unique()->numberBetween(100000, 999999);
            $nisn = '2025' . $lembaga->id . $randomSuffix;
            $nis = $lembaga->id . '25' . $faker->unique()->numberBetween(10000, 99999);
            
            Siswa::create([
                'user_id' => $user->id,
                'lembaga_id' => $lembaga->id,
                'kelas_id' => $faker->randomElement($kelasIds),
                'nisn' => $nisn,
                'nis' => $nis,
                'tempat_lahir' => $faker->city(),
                'tanggal_lahir' => $user->tanggal_lahir,
                'jenis_kelamin' => $user->jenis_kelamin,
                'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
                'alamat' => $user->alamat,
                'no_telp' => $user->phone,
                'nama_ayah' => $faker->name('male'),
                'nama_ibu' => $faker->name('female'),
                'pekerjaan_ayah' => $faker->jobTitle(),
                'pekerjaan_ibu' => $faker->randomElement(['Ibu Rumah Tangga', $faker->jobTitle()]),
                'status_aktif' => 'aktif',
                'tanggal_masuk' => $faker->randomElement([2022, 2023, 2024, 2025]) . '-07-01',
                'anak_ke' => $faker->numberBetween(1, 5),
                'jumlah_saudara' => $faker->numberBetween(0, 4),
            ]);
            
            echo "    ✅ Siswa: {$name} (NISN: {$nisn}, NIS: {$nis})\n";
        }
    }
}
