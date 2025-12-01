<?php

namespace App\Helpers;

use App\Models\Lembaga;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NISGenerator
{
    /**
     * Generate NIS dengan format standar: NSM + 2 digit tahun + 5 digit nomor urut
     * Format yang dihasilkan: [NSM][YY][NNNNN] (Total: 19 digit)
     * 
     * Contoh: 3125202010592500001
     * - NSM: 312520201059 (12 digit)
     * - Tahun: 25 (2 digit terakhir dari 2025)
     * - Nomor urut: 00001 (5 digit)
     * 
     * @param int $lembagaId ID lembaga
     * @param int|null $tahunMasuk Tahun masuk (default: tahun sekarang)
     * @return string NIS yang di-generate
     */
    public static function generate($lembagaId, $tahunMasuk = null)
    {
        try {
            // Ambil data lembaga
            $lembaga = Lembaga::find($lembagaId);
            if (!$lembaga) {
                throw new \Exception("Lembaga tidak ditemukan untuk ID: {$lembagaId}");
            }
            
            // Gunakan tahun sekarang jika tidak ditentukan
            if (!$tahunMasuk) {
                $tahunMasuk = date('Y');
            }
            
            // Ambil 2 digit terakhir tahun
            $tahun2Digit = substr($tahunMasuk, -2);
            
            // Gunakan NSM atau fallback ke ID lembaga yang di-pad
            $nsmPrefix = $lembaga->nsm ?: str_pad($lembaga->id, 12, '0', STR_PAD_LEFT);
            
            // Buat prefix: NSM + tahun 2 digit
            $prefix = $nsmPrefix . $tahun2Digit;
            
            // Cari nomor urut terakhir untuk tahun ini
            $lastNIS = Siswa::where('lembaga_id', $lembagaId)
                ->where('nis', 'like', $prefix . '%')
                ->orderBy('nis', 'desc')
                ->value('nis');
            
            if ($lastNIS) {
                // Ambil 5 digit terakhir sebagai nomor urut
                $lastNumber = (int) substr($lastNIS, -5);
                $nextNumber = $lastNumber + 1;
            } else {
                // Mulai dari nomor 1
                $nextNumber = 1;
            }
            
            // Format nomor urut menjadi 5 digit dengan leading zero
            $nomorUrut = str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            
            // Gabungkan: NSM + tahun 2 digit + nomor urut 5 digit
            $nis = $prefix . $nomorUrut;
            
            Log::info("NIS generated", [
                'lembaga_id' => $lembagaId,
                'nsm' => $nsmPrefix,
                'tahun' => $tahunMasuk,
                'tahun_2digit' => $tahun2Digit,
                'nomor_urut' => $nextNumber,
                'nis' => $nis,
                'length' => strlen($nis)
            ]);
            
            return $nis;
            
        } catch (\Exception $e) {
            Log::error('Failed to generate NIS', [
                'lembaga_id' => $lembagaId,
                'tahun_masuk' => $tahunMasuk,
                'error' => $e->getMessage()
            ]);
            
            // Fallback dengan format simple
            $fallbackNIS = date('Y') . str_pad($lembagaId, 2, '0', STR_PAD_LEFT) . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            Log::warning('Using fallback NIS', ['nis' => $fallbackNIS]);
            
            return $fallbackNIS;
        }
    }
    
    /**
     * Validasi format NIS
     * 
     * @param string $nis NIS yang akan divalidasi
     * @param int $lembagaId ID lembaga untuk validasi prefix
     * @return bool True jika format valid
     */
    public static function validateFormat($nis, $lembagaId)
    {
        // NIS harus 19 digit (12 NSM + 2 tahun + 5 urut)
        if (strlen($nis) !== 19) {
            return false;
        }
        
        // Harus berupa angka
        if (!is_numeric($nis)) {
            return false;
        }
        
        // Validasi prefix NSM
        $lembaga = Lembaga::find($lembagaId);
        if (!$lembaga) {
            return false;
        }
        
        $expectedPrefix = $lembaga->nsm ?: str_pad($lembaga->id, 12, '0', STR_PAD_LEFT);
        
        return strpos($nis, $expectedPrefix) === 0;
    }
    
    /**
     * Parse NIS untuk mendapatkan komponen-komponennya
     * 
     * @param string $nis NIS yang akan di-parse
     * @return array Array berisi nsm, tahun, dan nomor_urut
     */
    public static function parse($nis)
    {
        if (strlen($nis) !== 19) {
            return null;
        }
        
        return [
            'nsm' => substr($nis, 0, 12),
            'tahun_2digit' => substr($nis, 12, 2),
            'tahun_full' => '20' . substr($nis, 12, 2), // Asumsi tahun 20xx
            'nomor_urut' => substr($nis, 14, 5),
            'nomor_urut_int' => (int) substr($nis, 14, 5)
        ];
    }
}
