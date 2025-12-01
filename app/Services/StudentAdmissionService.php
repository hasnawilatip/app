<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\PenerimaanSiswaBaru;
use App\Models\Siswa;
use App\Models\Lembaga;
use App\Models\User;
use App\Services\ErrorTrackingService;
use Carbon\Carbon;

class StudentAdmissionService
{
    protected $lembagaId;
    protected $cacheTimeout = 1800; // 30 menit

    public function __construct($lembagaId)
    {
        $this->lembagaId = $lembagaId;
    }

    /**
     * Dashboard statistik penerimaan siswa baru
     */
    public function getDashboardStats($periode = null)
    {
        $cacheKey = "admission_stats_{$this->lembagaId}_" . ($periode ?: 'current');
        
        return Cache::remember($cacheKey, $this->cacheTimeout, function() use ($periode) {
            try {
                $query = PenerimaanSiswaBaru::where('lembaga_id', $this->lembagaId);
                
                if ($periode) {
                    $query->where('periode_pendaftaran', $periode);
                } else {
                    $query->whereYear('created_at', now()->year);
                }
                
                $stats = [
                    'total_pendaftar' => $query->count(),
                    'diterima' => $query->where('status', 'diterima')->count(),
                    'ditolak' => $query->where('status', 'ditolak')->count(),
                    'menunggu' => $query->where('status', 'menunggu')->count(),
                    'verifikasi' => $query->where('status', 'verifikasi')->count(),
                    'tingkat_penerimaan' => 0,
                    'trend_bulanan' => [],
                    'distribusi_jenjang' => [],
                    'target_vs_realisasi' => []
                ];
                
                // Hitung tingkat penerimaan
                if ($stats['total_pendaftar'] > 0) {
                    $stats['tingkat_penerimaan'] = round(
                        ($stats['diterima'] / $stats['total_pendaftar']) * 100, 2
                    );
                }
                
                // Trend bulanan
                $stats['trend_bulanan'] = $this->calculateMonthlyTrend($query);
                
                // Distribusi per jenjang
                $stats['distribusi_jenjang'] = $this->getJenjangDistribution($query);
                
                // Target vs Realisasi
                $stats['target_vs_realisasi'] = $this->getTargetVsRealization();
                
                return $stats;
                
            } catch (\Exception $e) {
                ErrorTrackingService::track($e, [
                    'service' => 'StudentAdmissionService',
                    'method' => 'getDashboardStats',
                    'periode' => $periode
                ]);
                
                return $this->getEmptyStats();
            }
        });
    }

    /**
     * Proses seleksi otomatis berdasarkan kriteria
     */
    public function processAutoSelection($criteria = [])
    {
        try {
            DB::beginTransaction();
            
            $pendaftarQuery = PenerimaanSiswaBaru::where('lembaga_id', $this->lembagaId)
                ->where('status', 'verifikasi');
            
            // Apply criteria filters
            if (isset($criteria['min_nilai'])) {
                $pendaftarQuery->where('rata_rata_nilai', '>=', $criteria['min_nilai']);
            }
            
            if (isset($criteria['max_usia'])) {
                $pendaftarQuery->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= ?', [$criteria['max_usia']]);
            }
            
            if (isset($criteria['jenjang'])) {
                $pendaftarQuery->where('jenjang_tujuan', $criteria['jenjang']);
            }
            
            $pendaftarList = $pendaftarQuery->get();
            
            $results = [
                'total_diproses' => 0,
                'diterima' => 0,
                'ditolak' => 0,
                'detail_seleksi' => []
            ];
            
            foreach ($pendaftarList as $pendaftar) {
                $score = $this->calculateSelectionScore($pendaftar, $criteria);
                $threshold = $criteria['passing_score'] ?? 70;
                
                $status = $score >= $threshold ? 'diterima' : 'ditolak';
                
                $pendaftar->update([
                    'status' => $status,
                    'skor_seleksi' => $score,
                    'tanggal_seleksi' => now(),
                    'keterangan_seleksi' => $this->generateSelectionNote($score, $threshold)
                ]);
                
                $results['total_diproses']++;
                $results[$status]++;
                
                $results['detail_seleksi'][] = [
                    'id' => $pendaftar->id,
                    'nama' => $pendaftar->nama_lengkap,
                    'skor' => $score,
                    'status' => $status
                ];
                
                // Kirim notifikasi
                $this->sendSelectionNotification($pendaftar, $status);
            }
            
            DB::commit();
            
            // Clear cache
            $this->clearAdmissionCache();
            
            return $results;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            ErrorTrackingService::track($e, [
                'service' => 'StudentAdmissionService',
                'method' => 'processAutoSelection',
                'criteria' => $criteria
            ]);
            
            throw $e;
        }
    }

    /**
     * Generate laporan penerimaan siswa
     */
    public function generateAdmissionReport($periode, $format = 'summary')
    {
        try {
            $query = PenerimaanSiswaBaru::where('lembaga_id', $this->lembagaId)
                ->where('periode_pendaftaran', $periode);
            
            $report = [
                'periode' => $periode,
                'generated_at' => now(),
                'summary' => $this->generateReportSummary($query),
                'details' => []
            ];
            
            if ($format === 'detailed') {
                $report['details'] = $this->generateDetailedReport($query);
            } elseif ($format === 'statistical') {
                $report['statistics'] = $this->generateStatisticalReport($query);
            }
            
            return $report;
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'StudentAdmissionService',
                'method' => 'generateAdmissionReport',
                'periode' => $periode,
                'format' => $format
            ]);
            
            throw $e;
        }
    }

    /**
     * Validasi kelengkapan dokumen
     */
    public function validateDocuments($pendaftarId)
    {
        try {
            $pendaftar = PenerimaanSiswaBaru::where('id', $pendaftarId)
                ->where('lembaga_id', $this->lembagaId)
                ->firstOrFail();
            
            $requiredDocs = $this->getRequiredDocuments($pendaftar->jenjang_tujuan);
            $validation = [
                'pendaftar_id' => $pendaftarId,
                'total_required' => count($requiredDocs),
                'completed' => 0,
                'missing' => [],
                'status' => 'incomplete',
                'completion_percentage' => 0
            ];
            
            foreach ($requiredDocs as $docType => $docInfo) {
                $fieldName = $docInfo['field'];
                
                if ($pendaftar->$fieldName && $this->validateDocumentFile($pendaftar->$fieldName)) {
                    $validation['completed']++;
                } else {
                    $validation['missing'][] = [
                        'type' => $docType,
                        'name' => $docInfo['name'],
                        'required' => $docInfo['required']
                    ];
                }
            }
            
            $validation['completion_percentage'] = round(
                ($validation['completed'] / $validation['total_required']) * 100, 2
            );
            
            $validation['status'] = $validation['completion_percentage'] >= 100 ? 'complete' : 'incomplete';
            
            return $validation;
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'service' => 'StudentAdmissionService',
                'method' => 'validateDocuments',
                'pendaftar_id' => $pendaftarId
            ]);
            
            throw $e;
        }
    }

    /**
     * Bulk operations untuk pendaftar
     */
    public function bulkOperation($operation, $pendaftarIds, $data = [])
    {
        try {
            DB::beginTransaction();
            
            $results = [
                'success' => 0,
                'failed' => 0,
                'errors' => []
            ];
            
            foreach ($pendaftarIds as $id) {
                try {
                    switch ($operation) {
                        case 'approve':
                            $this->approvePendaftar($id, $data);
                            break;
                        case 'reject':
                            $this->rejectPendaftar($id, $data);
                            break;
                        case 'move_to_verification':
                            $this->moveToVerification($id);
                            break;
                        case 'update_status':
                            $this->updateStatus($id, $data['status']);
                            break;
                        default:
                            throw new \Exception("Unknown operation: {$operation}");
                    }
                    
                    $results['success']++;
                    
                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = [
                        'id' => $id,
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            DB::commit();
            
            // Clear cache
            $this->clearAdmissionCache();
            
            return $results;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            ErrorTrackingService::track($e, [
                'service' => 'StudentAdmissionService',
                'method' => 'bulkOperation',
                'operation' => $operation
            ]);
            
            throw $e;
        }
    }

    /**
     * Hitung skor seleksi berdasarkan kriteria
     */
    protected function calculateSelectionScore($pendaftar, $criteria)
    {
        $score = 0;
        $maxScore = 100;
        
        // Nilai akademik (40%)
        if ($pendaftar->rata_rata_nilai) {
            $nilaiScore = ($pendaftar->rata_rata_nilai / 100) * 40;
            $score += $nilaiScore;
        }
        
        // Usia (20%)
        $usia = Carbon::parse($pendaftar->tanggal_lahir)->age;
        $usiaIdeal = $criteria['usia_ideal'] ?? 15;
        $selisihUsia = abs($usia - $usiaIdeal);
        $usiaScore = max(0, 20 - ($selisihUsia * 2));
        $score += $usiaScore;
        
        // Kelengkapan dokumen (20%)
        $dokumenValidation = $this->validateDocuments($pendaftar->id);
        $dokumenScore = ($dokumenValidation['completion_percentage'] / 100) * 20;
        $score += $dokumenScore;
        
        // Kriteria tambahan (20%)
        $tambahanScore = 20;
        
        // Jarak tempat tinggal
        if (isset($criteria['prioritas_lokal']) && $criteria['prioritas_lokal']) {
            if ($this->isLocalResident($pendaftar)) {
                $tambahanScore += 5;
            }
        }
        
        // Prestasi
        if ($pendaftar->prestasi) {
            $tambahanScore += 10;
        }
        
        // Rekomendasi
        if ($pendaftar->surat_rekomendasi) {
            $tambahanScore += 5;
        }
        
        $score += min($tambahanScore, 20);
        
        return round(min($score, $maxScore), 2);
    }

    /**
     * Get required documents by jenjang
     */
    protected function getRequiredDocuments($jenjang)
    {
        $docs = [
            'SD' => [
                'akte_kelahiran' => ['field' => 'file_akte', 'name' => 'Akte Kelahiran', 'required' => true],
                'kartu_keluarga' => ['field' => 'file_kk', 'name' => 'Kartu Keluarga', 'required' => true],
                'foto' => ['field' => 'file_foto', 'name' => 'Pas Foto', 'required' => true]
            ],
            'SMP' => [
                'ijazah_sd' => ['field' => 'file_ijazah', 'name' => 'Ijazah SD', 'required' => true],
                'akte_kelahiran' => ['field' => 'file_akte', 'name' => 'Akte Kelahiran', 'required' => true],
                'kartu_keluarga' => ['field' => 'file_kk', 'name' => 'Kartu Keluarga', 'required' => true],
                'foto' => ['field' => 'file_foto', 'name' => 'Pas Foto', 'required' => true]
            ],
            'SMA' => [
                'ijazah_smp' => ['field' => 'file_ijazah', 'name' => 'Ijazah SMP', 'required' => true],
                'akte_kelahiran' => ['field' => 'file_akte', 'name' => 'Akte Kelahiran', 'required' => true],
                'kartu_keluarga' => ['field' => 'file_kk', 'name' => 'Kartu Keluarga', 'required' => true],
                'foto' => ['field' => 'file_foto', 'name' => 'Pas Foto', 'required' => true]
            ]
        ];
        
        return $docs[$jenjang] ?? $docs['SD'];
    }

    /**
     * Validate document file
     */
    protected function validateDocumentFile($filePath)
    {
        if (!$filePath) return false;
        
        return Storage::exists($filePath);
    }

    /**
     * Generate monthly trend
     */
    protected function calculateMonthlyTrend($query)
    {
        $trends = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = (clone $query)->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            $trends[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }
        
        return $trends;
    }

    /**
     * Get jenjang distribution
     */
    protected function getJenjangDistribution($query)
    {
        return (clone $query)->selectRaw('jenjang_tujuan, COUNT(*) as count')
            ->groupBy('jenjang_tujuan')
            ->pluck('count', 'jenjang_tujuan')
            ->toArray();
    }

    /**
     * Clear admission cache
     */
    protected function clearAdmissionCache()
    {
        $patterns = [
            "admission_stats_{$this->lembagaId}_*",
            "admission_report_{$this->lembagaId}_*"
        ];
        
        foreach ($patterns as $pattern) {
            Cache::forget($pattern);
        }
    }

    /**
     * Get empty stats
     */
    protected function getEmptyStats()
    {
        return [
            'total_pendaftar' => 0,
            'diterima' => 0,
            'ditolak' => 0,
            'menunggu' => 0,
            'verifikasi' => 0,
            'tingkat_penerimaan' => 0,
            'trend_bulanan' => [],
            'distribusi_jenjang' => [],
            'target_vs_realisasi' => []
        ];
    }

    // Placeholder methods - implement as needed
    protected function getTargetVsRealization() { return []; }
    protected function generateSelectionNote($score, $threshold) { return "Skor: {$score}/{$threshold}"; }
    protected function sendSelectionNotification($pendaftar, $status) { /* Implement notification */ }
    protected function generateReportSummary($query) { return []; }
    protected function generateDetailedReport($query) { return []; }
    protected function generateStatisticalReport($query) { return []; }
    protected function approvePendaftar($id, $data) { /* Implement approval */ }
    protected function rejectPendaftar($id, $data) { /* Implement rejection */ }
    protected function moveToVerification($id) { /* Implement move to verification */ }
    protected function updateStatus($id, $status) { /* Implement status update */ }
    protected function isLocalResident($pendaftar) { return false; }
}
