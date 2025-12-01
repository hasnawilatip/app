<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class MutasiMasuk extends Model
{
    use HasFactory;

    protected $table = 'mutasi_masuk';

    protected $fillable = [
        'lembaga_id',
        'siswa_id',
        'nama_siswa',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'sekolah_asal',
        'alamat_sekolah_asal',
        'tanggal_mutasi',
        'kelas_tujuan_id',
        'nis_baru',
        'surat_mutasi',
        'rapor_terakhir',
        'alasan_mutasi',
        'catatan',
        'status_mutasi',
        'tanggal_verifikasi',
        'verified_by',
    ];

    protected $dates = [
        'tanggal_lahir',
        'tanggal_mutasi',
        'tanggal_verifikasi',
        'created_at',
        'updated_at'
    ];

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship dengan Siswa (setelah dibuat)
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relationship dengan Kelas Tujuan
     */
    public function kelasTujuan()
    {
        return $this->belongsTo(Kelas::class, 'kelas_tujuan_id');
    }

    /**
     * Relationship dengan User yang memverifikasi
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Generate NIS otomatis untuk siswa mutasi masuk
     * Format: NSM + 2 digit terakhir tahun masuk + 5 digit nomor urut
     */
    public static function generateNIS($lembagaId, $kelasTujuanId)
    {
        return \App\Helpers\NISGenerator::generate($lembagaId);
    }

    /**
     * Proses otomatis setelah mutasi masuk disetujui
     */
    public function processAutoEntry()
    {
        try {
            if ($this->status_mutasi !== 'diterima') {
                return false;
            }

            // 1. Generate NIS jika belum ada
            if (!$this->nis_baru) {
                $this->nis_baru = self::generateNIS($this->lembaga_id, $this->kelas_tujuan_id);
                $this->save();
            }

            // 2. Buat data Siswa baru
            $siswa = Siswa::create([
                'nama' => $this->nama_siswa,
                'nis' => $this->nis_baru,
                'nisn' => $this->nisn,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'agama' => $this->agama,
                'kelas_id' => $this->kelas_tujuan_id,
                'lembaga_id' => $this->lembaga_id, // Add this required field
                'alamat' => $this->alamat_sekolah_asal, // Temporary, bisa diupdate nanti
                'status_aktif' => true,
                'tanggal_masuk' => $this->tanggal_mutasi,
                'asal_sekolah' => $this->sekolah_asal,
            ]);

            // 3. Link ke mutasi masuk
            $this->siswa_id = $siswa->id;
            $this->save();

            // 4. Buku Induk akan otomatis dibuat via Siswa model boot() method
            // Tapi kita pastikan dengan manual call
            if (!$siswa->bukuInduk) {
                Siswa::createBukuIndukForSiswa($siswa);
            }

            Log::info("Successfully processed auto entry for mutasi masuk ID: {$this->id}, Siswa ID: {$siswa->id}");
            
            return $siswa;
            
        } catch (\Exception $e) {
            Log::error('Failed to process auto entry for mutasi masuk ID ' . $this->id . ': ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Boot method untuk auto-processing
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-process saat status diubah menjadi 'diterima'
        static::updated(function ($mutasiMasuk) {
            if ($mutasiMasuk->isDirty('status_mutasi') && 
                $mutasiMasuk->status_mutasi === 'diterima' && 
                !$mutasiMasuk->siswa_id) {
                
                $mutasiMasuk->processAutoEntry();
            }
        });
    }
}
