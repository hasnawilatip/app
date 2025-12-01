<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Yayasan;
use Illuminate\Support\Facades\DB;

class CreateYayasanCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'yayasan:create {nama?} {alamat?} {kota?} {provinsi?} {telepon?} {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat data yayasan secara otomatis dengan default atau nilai yang diberikan';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Memeriksa data yayasan...');
        
        // Periksa apakah sudah ada data yayasan
        $yayasanExists = DB::table('yayasan')->exists();
        
        if ($yayasanExists) {
            $this->info('Data yayasan sudah ada di database.');
            
            if ($this->confirm('Apakah Anda ingin memperbarui data yayasan yang sudah ada?', false)) {
                $yayasan = Yayasan::first();
                $this->updateYayasan($yayasan);
            } else {
                $this->info('Operasi dibatalkan.');
                return Command::SUCCESS;
            }
        } else {
            $this->info('Belum ada data yayasan. Membuat data baru...');
            $this->createYayasan();
        }
        
        return Command::SUCCESS;
    }
    
    /**
     * Membuat data yayasan baru
     */
    private function createYayasan()
    {
        $nama = $this->argument('nama') ?: $this->ask('Nama Yayasan', 'Yayasan Pendidikan Islam Al-Hidayah');
        $alamat = $this->argument('alamat') ?: $this->ask('Alamat Yayasan', 'Jl. Pendidikan No. 123');
        $kota = $this->argument('kota') ?: $this->ask('Kota', 'Jakarta Selatan');
        $provinsi = $this->argument('provinsi') ?: $this->ask('Provinsi', 'DKI Jakarta');
        $telepon = $this->argument('telepon') ?: $this->ask('Telepon', '021-12345678');
        $email = $this->argument('email') ?: $this->ask('Email', 'info@al-hidayah.edu.id');
        
        $kode = strtoupper(substr(str_replace(' ', '', $nama), 0, 3)) . '-' . rand(100, 999);
        
        $yayasan = new Yayasan();
        $yayasan->nama = $nama;
        $yayasan->kode = $kode;
        $yayasan->alamat = $alamat;
        $yayasan->kota = $kota;
        $yayasan->provinsi = $provinsi;
        $yayasan->telepon = $telepon;
        $yayasan->email = $email;
        $yayasan->website = 'https://www.' . strtolower(str_replace(' ', '-', $nama)) . '.edu.id';
        $yayasan->deskripsi = "$nama adalah lembaga pendidikan yang berfokus pada pengembangan karakter dan kualitas pendidikan Islam.";
        $yayasan->visi = "Menjadi lembaga pendidikan Islam terdepan yang menghasilkan generasi beriman, berilmu, dan berakhlak mulia.";
        $yayasan->misi = "Menyelenggarakan pendidikan Islam berkualitas, Membangun karakter Islami, Mengembangkan potensi peserta didik secara optimal.";
        $yayasan->status = true;
        
        $yayasan->save();
        
        $this->info('Data yayasan berhasil dibuat!');
        $this->table(
            ['Nama', 'Kode', 'Alamat', 'Kota', 'Telepon', 'Email'],
            [[$yayasan->nama, $yayasan->kode, $yayasan->alamat, $yayasan->kota, $yayasan->telepon, $yayasan->email]]
        );
    }
    
    /**
     * Memperbarui data yayasan yang sudah ada
     */
    private function updateYayasan($yayasan)
    {
        $nama = $this->argument('nama') ?: $this->ask('Nama Yayasan', $yayasan->nama);
        $alamat = $this->argument('alamat') ?: $this->ask('Alamat Yayasan', $yayasan->alamat);
        $kota = $this->argument('kota') ?: $this->ask('Kota', $yayasan->kota);
        $provinsi = $this->argument('provinsi') ?: $this->ask('Provinsi', $yayasan->provinsi);
        $telepon = $this->argument('telepon') ?: $this->ask('Telepon', $yayasan->telepon);
        $email = $this->argument('email') ?: $this->ask('Email', $yayasan->email);
        
        $yayasan->nama = $nama;
        $yayasan->alamat = $alamat;
        $yayasan->kota = $kota;
        $yayasan->provinsi = $provinsi;
        $yayasan->telepon = $telepon;
        $yayasan->email = $email;
        
        $yayasan->save();
        
        $this->info('Data yayasan berhasil diperbarui!');
        $this->table(
            ['Nama', 'Kode', 'Alamat', 'Kota', 'Telepon', 'Email'],
            [[$yayasan->nama, $yayasan->kode, $yayasan->alamat, $yayasan->kota, $yayasan->telepon, $yayasan->email]]
        );
    }
}
