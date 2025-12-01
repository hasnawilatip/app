<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAjaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all lembaga to create tahun ajaran for each
        $lembagas = DB::table('lembaga')->where('status', 'aktif')->get();

        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        $prevYear = $currentYear - 1;

        $tahunAjaranData = [
            [
                'nama' => ($prevYear) . '/' . $currentYear,
                'tahun_mulai' => $prevYear,
                'tahun_selesai' => $currentYear,
                'semester_aktif' => 2,
                'tanggal_mulai' => $prevYear . '-07-15',
                'tanggal_selesai' => $currentYear . '-06-30',
                'status' => 'selesai'
            ],
            [
                'nama' => $currentYear . '/' . $nextYear,
                'tahun_mulai' => $currentYear,
                'tahun_selesai' => $nextYear,
                'semester_aktif' => 1,
                'tanggal_mulai' => $currentYear . '-07-15',
                'tanggal_selesai' => $nextYear . '-06-30',
                'status' => 'aktif'
            ],
            [
                'nama' => $nextYear . '/' . ($nextYear + 1),
                'tahun_mulai' => $nextYear,
                'tahun_selesai' => $nextYear + 1,
                'semester_aktif' => 1,
                'tanggal_mulai' => $nextYear . '-07-15',
                'tanggal_selesai' => ($nextYear + 1) . '-06-30',
                'status' => 'rencana'
            ]
        ];

        foreach ($lembagas as $lembaga) {
            foreach ($tahunAjaranData as $tahunAjaran) {
                // Check if already exists
                $exists = DB::table('tahun_ajaran')
                    ->where('lembaga_id', $lembaga->id)
                    ->where('nama', $tahunAjaran['nama'])
                    ->exists();

                if (!$exists) {
                    DB::table('tahun_ajaran')->insert([
                        'nama' => $tahunAjaran['nama'],
                        'tahun_mulai' => $tahunAjaran['tahun_mulai'],
                        'tahun_selesai' => $tahunAjaran['tahun_selesai'],
                        'semester_aktif' => $tahunAjaran['semester_aktif'],
                        'tanggal_mulai' => $tahunAjaran['tanggal_mulai'],
                        'tanggal_selesai' => $tahunAjaran['tanggal_selesai'],
                        'status' => $tahunAjaran['status'],
                        'lembaga_id' => $lembaga->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Ensure only one active tahun ajaran per lembaga
            DB::table('tahun_ajaran')
                ->where('lembaga_id', $lembaga->id)
                ->where('nama', '!=', $currentYear . '/' . $nextYear)
                ->where('status', 'aktif')
                ->update(['status' => 'selesai']);
        }

        echo "✅ Tahun ajaran seeded for " . count($lembagas) . " lembaga\n";
        echo "✅ Active year: $currentYear/$nextYear\n";
    }
}
