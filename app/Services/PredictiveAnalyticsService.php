<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Nilai;
use App\Models\Absensi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PredictiveAnalyticsService
{
    /**
     * Predict academic performance based on historical data
     */
    public function predictAcademicPerformance($siswa_id, $mata_pelajaran_id = null)
    {
        $siswa = Siswa::findOrFail($siswa_id);
        
        // Get historical grades
        $query = DB::table('nilai')
            ->where('siswa_id', $siswa_id)
            ->orderBy('created_at', 'desc')
            ->limit(10);
            
        if ($mata_pelajaran_id) {
            $query->where('mata_pelajaran_id', $mata_pelajaran_id);
        }
        
        $grades = $query->get();
        
        if ($grades->count() < 3) {
            return [
                'prediction' => 'insufficient_data',
                'confidence' => 0,
                'trend' => 'unknown',
                'recommendation' => 'Perlu lebih banyak data untuk prediksi akurat'
            ];
        }
        
        // Calculate trend
        $recent_grades = $grades->take(5)->pluck('nilai')->toArray();
        $older_grades = $grades->skip(5)->take(5)->pluck('nilai')->toArray();
        
        $recent_avg = array_sum($recent_grades) / count($recent_grades);
        $older_avg = count($older_grades) > 0 ? array_sum($older_grades) / count($older_grades) : $recent_avg;
        
        $trend_direction = $recent_avg - $older_avg;
        
        // Determine trend and prediction
        if ($trend_direction > 5) {
            $trend = 'improving';
            $prediction = 'excellent';
        } elseif ($trend_direction > 0) {
            $trend = 'stable_up';
            $prediction = 'good';
        } elseif ($trend_direction > -5) {
            $trend = 'stable';
            $prediction = 'average';
        } else {
            $trend = 'declining';
            $prediction = 'at_risk';
        }
        
        // Calculate confidence based on data consistency
        $variance = $this->calculateVariance($recent_grades);
        $confidence = min(100, max(20, 100 - ($variance * 2)));
        
        // Generate recommendations
        $recommendation = $this->generateAcademicRecommendation($prediction, $trend, $recent_avg);
        
        return [
            'prediction' => $prediction,
            'confidence' => round($confidence),
            'trend' => $trend,
            'current_average' => round($recent_avg, 1),
            'trend_change' => round($trend_direction, 1),
            'recommendation' => $recommendation,
            'data_points' => $grades->count()
        ];
    }
    
    /**
     * Predict payment behavior
     */
    public function predictPaymentBehavior($siswa_id)
    {
        $siswa = Siswa::findOrFail($siswa_id);
        
        // Get payment history
        $tagihan_history = DB::table('tagihan')
            ->leftJoin('pembayaran', 'tagihan.id', '=', 'pembayaran.tagihan_id')
            ->where('tagihan.siswa_id', $siswa_id)
            ->select(
                'tagihan.id',
                'tagihan.jumlah',
                'tagihan.tanggal_jatuh_tempo',
                'pembayaran.tanggal_bayar',
                'pembayaran.jumlah as jumlah_bayar'
            )
            ->orderBy('tagihan.tanggal_jatuh_tempo', 'desc')
            ->limit(12)
            ->get();
            
        if ($tagihan_history->count() < 3) {
            return [
                'risk_level' => 'unknown',
                'confidence' => 0,
                'prediction' => 'insufficient_data',
                'recommendation' => 'Perlu lebih banyak riwayat pembayaran'
            ];
        }
        
        // Analyze payment patterns
        $late_payments = 0;
        $total_payments = 0;
        $avg_delay_days = 0;
        $total_delay_days = 0;
        
        foreach ($tagihan_history as $tagihan) {
            if ($tagihan->tanggal_bayar) {
                $total_payments++;
                $due_date = Carbon::parse($tagihan->tanggal_jatuh_tempo);
                $pay_date = Carbon::parse($tagihan->tanggal_bayar);
                
                if ($pay_date->gt($due_date)) {
                    $late_payments++;
                    $delay_days = $due_date->diffInDays($pay_date);
                    $total_delay_days += $delay_days;
                }
            }
        }
        
        $late_payment_rate = $total_payments > 0 ? ($late_payments / $total_payments) * 100 : 0;
        $avg_delay_days = $late_payments > 0 ? $total_delay_days / $late_payments : 0;
        
        // Determine risk level
        if ($late_payment_rate > 60 || $avg_delay_days > 30) {
            $risk_level = 'high';
            $prediction = 'likely_late';
        } elseif ($late_payment_rate > 30 || $avg_delay_days > 15) {
            $risk_level = 'medium';
            $prediction = 'possible_late';
        } else {
            $risk_level = 'low';
            $prediction = 'on_time';
        }
        
        $confidence = min(100, $total_payments * 8);
        $recommendation = $this->generatePaymentRecommendation($risk_level, $late_payment_rate, $avg_delay_days);
        
        return [
            'risk_level' => $risk_level,
            'confidence' => round($confidence),
            'prediction' => $prediction,
            'late_payment_rate' => round($late_payment_rate, 1),
            'avg_delay_days' => round($avg_delay_days, 1),
            'recommendation' => $recommendation,
            'total_payments_analyzed' => $total_payments
        ];
    }
    
    /**
     * Analyze attendance patterns
     */
    public function analyzeAttendancePattern($siswa_id, $period_months = 3)
    {
        $start_date = Carbon::now()->subMonths($period_months);
        
        $attendance_data = DB::table('absensi')
            ->where('siswa_id', $siswa_id)
            ->where('tanggal', '>=', $start_date)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');
            
        $total_days = DB::table('absensi')
            ->where('siswa_id', $siswa_id)
            ->where('tanggal', '>=', $start_date)
            ->count();
            
        if ($total_days < 10) {
            return [
                'risk_level' => 'unknown',
                'attendance_rate' => 0,
                'pattern' => 'insufficient_data',
                'recommendation' => 'Perlu lebih banyak data kehadiran'
            ];
        }
        
        $hadir = $attendance_data->get('hadir')->count ?? 0;
        $sakit = $attendance_data->get('sakit')->count ?? 0;
        $izin = $attendance_data->get('izin')->count ?? 0;
        $alpha = $attendance_data->get('alpha')->count ?? 0;
        
        $attendance_rate = (($hadir + $sakit + $izin) / $total_days) * 100;
        $alpha_rate = ($alpha / $total_days) * 100;
        
        // Determine risk level
        if ($attendance_rate < 70 || $alpha_rate > 20) {
            $risk_level = 'high';
            $pattern = 'irregular';
        } elseif ($attendance_rate < 85 || $alpha_rate > 10) {
            $risk_level = 'medium';
            $pattern = 'concerning';
        } else {
            $risk_level = 'low';
            $pattern = 'regular';
        }
        
        $recommendation = $this->generateAttendanceRecommendation($risk_level, $attendance_rate, $alpha_rate);
        
        return [
            'risk_level' => $risk_level,
            'attendance_rate' => round($attendance_rate, 1),
            'alpha_rate' => round($alpha_rate, 1),
            'pattern' => $pattern,
            'total_days' => $total_days,
            'breakdown' => [
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpha' => $alpha
            ],
            'recommendation' => $recommendation
        ];
    }
    
    /**
     * Get dashboard analytics summary
     */
    public function getDashboardAnalytics($lembaga_id = null)
    {
        $cache_key = "dashboard_analytics_" . ($lembaga_id ?? 'all');
        
        return Cache::remember($cache_key, 3600, function () use ($lembaga_id) {
            $query = Siswa::query();
            
            if ($lembaga_id) {
                $query->where('lembaga_id', $lembaga_id);
            }
            
            $total_students = $query->count();
            
            // Academic risk analysis
            $academic_risk = $this->calculateAcademicRiskSummary($lembaga_id);
            
            // Payment risk analysis
            $payment_risk = $this->calculatePaymentRiskSummary($lembaga_id);
            
            // Attendance risk analysis
            $attendance_risk = $this->calculateAttendanceRiskSummary($lembaga_id);
            
            return [
                'total_students' => $total_students,
                'academic_risk' => $academic_risk,
                'payment_risk' => $payment_risk,
                'attendance_risk' => $attendance_risk,
                'last_updated' => Carbon::now()
            ];
        });
    }
    
    /**
     * Calculate variance for prediction confidence
     */
    private function calculateVariance($values)
    {
        $mean = array_sum($values) / count($values);
        $variance = array_sum(array_map(function($x) use ($mean) {
            return pow($x - $mean, 2);
        }, $values)) / count($values);
        
        return sqrt($variance);
    }
    
    /**
     * Generate academic recommendations
     */
    private function generateAcademicRecommendation($prediction, $trend, $average)
    {
        $recommendations = [
            'excellent' => [
                'Pertahankan performa yang luar biasa!',
                'Berikan tantangan tambahan untuk mengembangkan potensi',
                'Jadikan sebagai mentor untuk teman-teman'
            ],
            'good' => [
                'Performa baik, tingkatkan konsistensi',
                'Fokus pada mata pelajaran yang masih lemah',
                'Berikan apresiasi untuk memotivasi'
            ],
            'average' => [
                'Perlukan pendampingan tambahan',
                'Identifikasi kesulitan belajar spesifik',
                'Berikan latihan tambahan'
            ],
            'at_risk' => [
                'PERLU PERHATIAN KHUSUS!',
                'Lakukan konseling akademik segera',
                'Libatkan orang tua dalam pembelajaran',
                'Pertimbangkan les tambahan'
            ]
        ];
        
        return $recommendations[$prediction] ?? ['Monitoring berkelanjutan diperlukan'];
    }
    
    /**
     * Generate payment recommendations
     */
    private function generatePaymentRecommendation($risk_level, $late_rate, $avg_delay)
    {
        if ($risk_level === 'high') {
            return [
                'PERLU TINDAKAN SEGERA!',
                'Hubungi orang tua untuk pembahasan pembayaran',
                'Tawarkan sistem cicilan atau keringanan',
                'Monitor pembayaran mingguan'
            ];
        } elseif ($risk_level === 'medium') {
            return [
                'Kirim pengingat pembayaran lebih awal',
                'Berikan notifikasi 1 minggu sebelum jatuh tempo',
                'Tawarkan sistem pembayaran otomatis'
            ];
        } else {
            return [
                'Pembayaran terpercaya',
                'Berikan apresiasi untuk kedisiplinan',
                'Pertahankan komunikasi rutin'
            ];
        }
    }
    
    /**
     * Generate attendance recommendations
     */
    private function generateAttendanceRecommendation($risk_level, $attendance_rate, $alpha_rate)
    {
        if ($risk_level === 'high') {
            return [
                'PERLU PERHATIAN SEGERA!',
                'Lakukan home visit atau konseling',
                'Libatkan BK dan orang tua',
                'Buat kontrak kehadiran'
            ];
        } elseif ($risk_level === 'medium') {
            return [
                'Monitor kehadiran mingguan',
                'Berikan motivasi dan dukungan',
                'Identifikasi penyebab ketidakhadiran'
            ];
        } else {
            return [
                'Kehadiran baik',
                'Pertahankan motivasi belajar',
                'Berikan apresiasi'
            ];
        }
    }
    
    /**
     * Calculate academic risk summary for dashboard
     */
    private function calculateAcademicRiskSummary($lembaga_id)
    {
        // This would be implemented with actual calculation logic
        // For now, return sample data structure
        return [
            'high_risk' => 15,
            'medium_risk' => 45,
            'low_risk' => 120,
            'excellent' => 30
        ];
    }
    
    /**
     * Calculate payment risk summary for dashboard
     */
    private function calculatePaymentRiskSummary($lembaga_id)
    {
        return [
            'high_risk' => 25,
            'medium_risk' => 55,
            'low_risk' => 130
        ];
    }
    
    /**
     * Calculate attendance risk summary for dashboard
     */
    private function calculateAttendanceRiskSummary($lembaga_id)
    {
        return [
            'high_risk' => 20,
            'medium_risk' => 40,
            'low_risk' => 150
        ];
    }
}
