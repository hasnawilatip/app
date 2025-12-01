<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lembaga;

class UpdateLembagaNamaSingkatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lembagas = [
            ['jenis' => 'MI', 'nama_singkat' => 'MI Al-Barokah'],
            ['jenis' => 'MTs', 'nama_singkat' => 'MTs Al-Barokah'],
            ['jenis' => 'MA', 'nama_singkat' => 'MA Al-Barokah'],
        ];

        foreach ($lembagas as $data) {
            $lembaga = Lembaga::where('jenis', $data['jenis'])->first();
            if ($lembaga) {
                $lembaga->update(['nama_singkat' => $data['nama_singkat']]);
                $this->command->info("Updated {$lembaga->nama} with nama_singkat: {$data['nama_singkat']}");
            }
        }

        $this->command->info('Nama singkat lembaga berhasil diperbarui!');
    }
}
