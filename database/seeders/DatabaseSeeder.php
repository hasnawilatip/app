<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create superadmin user first
        $this->call(SuperAdminSeeder::class);

        // Create yayasan data
        $this->call(YayasanSeeder::class);
        
        // Create sample data for all lembaga
        $this->call(SampleDataSeeder::class);
        
        // Create attendance data
        $this->call(AbsensiSeeder::class);
    }
}
