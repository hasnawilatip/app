<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AIAcademicPredictionService
{
    /**
     * Advanced AI-powered academic performance prediction
     */
    public function predictAdvancedAcademicPerformance($siswa_id, $prediction_period_months = 6)
    {
        $siswa = Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
        
        // Get comprehensive historical data
        $historical_data = $this->getComprehensiveHistoricalData($siswa_id);
        
        if (count($historical_data['grades']) < 5) {
            return [
                'prediction_type' => 'insufficient_data',
                'confidence' => 0,
                'recommendations' => ['Diperlukan minimal 5 data nilai untuk prediksi AI yang akurat']
            ];
        }
        
        // Apply machine learning algorithms
        $ml_prediction = $this->applyMachineLearningPrediction($historical_data);
        
        // Generate detailed insights
        $insights = $this->generateDetailedInsights($historical_data, $ml_prediction);
        
        // Risk assessment with early warning
        $risk_assessment = $this->performAdvancedRiskAssessment($historical_data, $ml_prediction);
        
        // Personalized recommendations using AI
        $ai_recommendations = $this->generateAIRecommendations($siswa, $historical_data, $ml_prediction, $risk_assessment);
        
        return [
            'siswa_info' => [
                'id' => $siswa->id,
                'nama' => $siswa->nama,
                'kelas' => $siswa->kelas->nama ?? '-',
                'lembaga' => $siswa->lembaga->nama ?? '-'
            ],
            'prediction' => $ml_prediction,
            'insights' => $insights,
            'risk_assessment' => $risk_assessment,
            'recommendations' => $ai_recommendations,
            'prediction_period' => $prediction_period_months,
            'generated_at' => Carbon::now(),
            'model_version' => '2.0-AI'
        ];
    }
    
    /**
     * Get comprehensive historical data for ML analysis
     */
    private function getComprehensiveHistoricalData($siswa_id)
    {
        // Academic performance data
        $grades = DB::table('nilai')
            ->join('mata_pelajarans', 'nilai.mata_pelajaran_id', '=', 'mata_pelajarans.id')
            ->where('nilai.siswa_id', $siswa_id)
            ->select(
                'nilai.nilai',
                'nilai.created_at',
                'mata_pelajarans.nama as mata_pelajaran',
                'mata_pelajarans.kategori',
                'nilai.semester',
                'nilai.tahun_ajaran'
            )
            ->orderBy('nilai.created_at', 'desc')
            ->limit(50)
            ->get()
            ->toArray();
            
        // Attendance data
        $attendance = DB::table('absensi')
            ->where('siswa_id', $siswa_id)
            ->where('tanggal', '>=', Carbon::now()->subMonths(12))
            ->select('status', 'tanggal')
            ->get()
            ->toArray();
            
        // Payment behavior (as indicator of family stability)
        $payment_history = DB::table('tagihan')
            ->leftJoin('pembayaran', 'tagihan.id', '=', 'pembayaran.tagihan_id')
            ->where('tagihan.siswa_id', $siswa_id)
            ->select(
                'tagihan.tanggal_jatuh_tempo',
                'pembayaran.tanggal_bayar',
                'tagihan.jumlah'
            )
            ->orderBy('tagihan.tanggal_jatuh_tempo', 'desc')
            ->limit(20)
            ->get()
            ->toArray();
            
        return [
            'grades' => $grades,
            'attendance' => $attendance,
            'payment_history' => $payment_history
        ];
    }
    
    /**
     * Apply machine learning prediction algorithms
     */
    private function applyMachineLearningPrediction($data)
    {
        $grades = $data['grades'];
        
        // Feature extraction
        $features = $this->extractFeatures($data);
        
        // Linear regression for trend analysis
        $trend_analysis = $this->performLinearRegression($grades);
        
        // Moving average with weights for recent performance
        $weighted_average = $this->calculateWeightedMovingAverage($grades);
        
        // Seasonal analysis (semester patterns)
        $seasonal_patterns = $this->analyzeSeasonalPatterns($grades);
        
        // Subject-specific performance analysis
        $subject_analysis = $this->analyzeSubjectPerformance($grades);
        
        // Ensemble prediction (combining multiple algorithms)
        $ensemble_prediction = $this->ensemblePrediction([
            'trend' => $trend_analysis,
            'weighted_avg' => $weighted_average,
            'seasonal' => $seasonal_patterns,
            'subject_specific' => $subject_analysis
        ]);
        
        return [
            'predicted_average' => $ensemble_prediction['average'],
            'confidence_score' => $ensemble_prediction['confidence'],
            'trend_direction' => $trend_analysis['direction'],
            'trend_strength' => $trend_analysis['strength'],
            'seasonal_factor' => $seasonal_patterns['factor'],
            'subject_strengths' => $subject_analysis['strengths'],
            'subject_weaknesses' => $subject_analysis['weaknesses'],
            'volatility_index' => $features['volatility'],
            'consistency_score' => $features['consistency']
        ];
    }
    
    /**
     * Extract machine learning features from historical data
     */
    private function extractFeatures($data)
    {
        $grades = collect($data['grades'])->pluck('nilai')->toArray();
        $attendance = $data['attendance'];
        
        // Calculate statistical features
        $mean = array_sum($grades) / count($grades);
        $variance = array_sum(array_map(function($x) use ($mean) {
            return pow($x - $mean, 2);
        }, $grades)) / count($grades);
        
        $volatility = sqrt($variance);
        
        // Consistency score (lower volatility = higher consistency)
        $consistency = max(0, 100 - ($volatility * 2));
        
        // Attendance rate as feature
        $total_attendance = count($attendance);
        $present_count = count(array_filter($attendance, function($a) {
            return in_array($a->status, ['hadir', 'sakit', 'izin']);
        }));
        
        $attendance_rate = $total_attendance > 0 ? ($present_count / $total_attendance) * 100 : 0;
        
        return [
            'mean' => $mean,
            'variance' => $variance,
            'volatility' => $volatility,
            'consistency' => $consistency,
            'attendance_rate' => $attendance_rate,
            'grade_count' => count($grades)
        ];
    }
    
    /**
     * Perform linear regression for trend analysis
     */
    private function performLinearRegression($grades)
    {
        if (count($grades) < 3) {
            return ['direction' => 'insufficient_data', 'strength' => 0, 'slope' => 0];
        }
        
        $n = count($grades);
        $x_values = range(1, $n);
        $y_values = array_column($grades, 'nilai');
        
        // Calculate regression coefficients
        $sum_x = array_sum($x_values);
        $sum_y = array_sum($y_values);
        $sum_xy = 0;
        $sum_x2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sum_xy += $x_values[$i] * $y_values[$i];
            $sum_x2 += $x_values[$i] * $x_values[$i];
        }
        
        $slope = ($n * $sum_xy - $sum_x * $sum_y) / ($n * $sum_x2 - $sum_x * $sum_x);
        $intercept = ($sum_y - $slope * $sum_x) / $n;
        
        // Determine trend direction and strength
        $direction = $slope > 0.5 ? 'improving' : ($slope < -0.5 ? 'declining' : 'stable');
        $strength = min(100, abs($slope) * 20); // Normalize to 0-100 scale
        
        return [
            'direction' => $direction,
            'strength' => round($strength, 1),
            'slope' => round($slope, 3),
            'intercept' => round($intercept, 2)
        ];
    }
    
    /**
     * Calculate weighted moving average (recent grades have more weight)
     */
    private function calculateWeightedMovingAverage($grades)
    {
        $recent_grades = array_slice($grades, 0, 10); // Last 10 grades
        $weights = [];
        $weighted_sum = 0;
        $weight_sum = 0;
        
        // Exponential weights (more recent = higher weight)
        for ($i = 0; $i < count($recent_grades); $i++) {
            $weight = exp(-$i * 0.2); // Exponential decay
            $weights[] = $weight;
            $weighted_sum += $recent_grades[$i]->nilai * $weight;
            $weight_sum += $weight;
        }
        
        $weighted_average = $weight_sum > 0 ? $weighted_sum / $weight_sum : 0;
        
        return [
            'weighted_average' => round($weighted_average, 2),
            'weights_used' => count($weights),
            'confidence' => min(100, count($recent_grades) * 10)
        ];
    }
    
    /**
     * Analyze seasonal patterns in academic performance
     */
    private function analyzeSeasonalPatterns($grades)
    {
        $semester_performance = [];
        
        foreach ($grades as $grade) {
            $semester = $grade->semester ?? 'unknown';
            if (!isset($semester_performance[$semester])) {
                $semester_performance[$semester] = [];
            }
            $semester_performance[$semester][] = $grade->nilai;
        }
        
        $semester_averages = [];
        foreach ($semester_performance as $semester => $nilai_array) {
            $semester_averages[$semester] = array_sum($nilai_array) / count($nilai_array);
        }
        
        // Calculate seasonal factor
        $overall_avg = array_sum($semester_averages) / count($semester_averages);
        $seasonal_factor = 1.0;
        
        if (count($semester_averages) > 1) {
            $variance = array_sum(array_map(function($avg) use ($overall_avg) {
                return pow($avg - $overall_avg, 2);
            }, $semester_averages)) / count($semester_averages);
            
            $seasonal_factor = 1 + ($variance / 100); // Normalize variance
        }
        
        return [
            'semester_averages' => $semester_averages,
            'factor' => round($seasonal_factor, 3),
            'strongest_semester' => count($semester_averages) > 0 ? array_keys($semester_averages, max($semester_averages))[0] : 'unknown'
        ];
    }
    
    /**
     * Analyze subject-specific performance
     */
    private function analyzeSubjectPerformance($grades)
    {
        $subject_performance = [];
        
        foreach ($grades as $grade) {
            $subject = $grade->mata_pelajaran;
            if (!isset($subject_performance[$subject])) {
                $subject_performance[$subject] = [];
            }
            $subject_performance[$subject][] = $grade->nilai;
        }
        
        $subject_averages = [];
        foreach ($subject_performance as $subject => $nilai_array) {
            $subject_averages[$subject] = array_sum($nilai_array) / count($nilai_array);
        }
        
        // Sort subjects by performance
        arsort($subject_averages);
        
        $strengths = array_slice(array_keys($subject_averages), 0, 3, true);
        $weaknesses = array_slice(array_keys($subject_averages), -3, 3, true);
        
        return [
            'subject_averages' => $subject_averages,
            'strengths' => $strengths,
            'weaknesses' => array_reverse($weaknesses)
        ];
    }
    
    /**
     * Ensemble prediction combining multiple algorithms
     */
    private function ensemblePrediction($predictions)
    {
        $weights = [
            'trend' => 0.3,
            'weighted_avg' => 0.4,
            'seasonal' => 0.2,
            'subject_specific' => 0.1
        ];
        
        // Calculate weighted average prediction
        $predicted_average = 0;
        $total_confidence = 0;
        
        if (isset($predictions['weighted_avg']['weighted_average'])) {
            $predicted_average += $predictions['weighted_avg']['weighted_average'] * $weights['weighted_avg'];
            $total_confidence += $predictions['weighted_avg']['confidence'] * $weights['weighted_avg'];
        }
        
        if (isset($predictions['subject_specific']['subject_averages'])) {
            $subject_avg = array_sum($predictions['subject_specific']['subject_averages']) / 
                          count($predictions['subject_specific']['subject_averages']);
            $predicted_average += $subject_avg * $weights['subject_specific'];
            $total_confidence += 80 * $weights['subject_specific']; // Base confidence for subject analysis
        }
        
        // Apply trend adjustment
        if ($predictions['trend']['direction'] === 'improving') {
            $predicted_average += $predictions['trend']['strength'] * 0.1;
        } elseif ($predictions['trend']['direction'] === 'declining') {
            $predicted_average -= $predictions['trend']['strength'] * 0.1;
        }
        
        return [
            'average' => round($predicted_average, 2),
            'confidence' => round($total_confidence, 1)
        ];
    }
    
    /**
     * Generate detailed insights from prediction analysis
     */
    private function generateDetailedInsights($data, $prediction)
    {
        $insights = [];
        
        // Performance trend insight
        if ($prediction['trend_direction'] === 'improving') {
            $insights[] = "📈 Performa akademik menunjukkan tren PENINGKATAN dengan kekuatan {$prediction['trend_strength']}%";
        } elseif ($prediction['trend_direction'] === 'declining') {
            $insights[] = "📉 Performa akademik menunjukkan tren PENURUNAN dengan kekuatan {$prediction['trend_strength']}%";
        } else {
            $insights[] = "📊 Performa akademik relatif STABIL dalam periode terakhir";
        }
        
        // Consistency insight
        if ($prediction['consistency_score'] > 80) {
            $insights[] = "🎯 Siswa menunjukkan KONSISTENSI tinggi (skor: {$prediction['consistency_score']})";
        } elseif ($prediction['consistency_score'] < 50) {
            $insights[] = "⚠️ Performa siswa FLUKTUATIF (skor konsistensi: {$prediction['consistency_score']})";
        }
        
        // Subject-specific insights
        if (!empty($prediction['subject_strengths'])) {
            $strengths = implode(', ', $prediction['subject_strengths']);
            $insights[] = "💪 Mata pelajaran unggulan: {$strengths}";
        }
        
        if (!empty($prediction['subject_weaknesses'])) {
            $weaknesses = implode(', ', $prediction['subject_weaknesses']);
            $insights[] = "🎯 Area yang perlu ditingkatkan: {$weaknesses}";
        }
        
        // Confidence insight
        if ($prediction['confidence_score'] > 85) {
            $insights[] = "✅ Prediksi memiliki tingkat akurasi TINGGI ({$prediction['confidence_score']}%)";
        } elseif ($prediction['confidence_score'] < 60) {
            $insights[] = "⚠️ Prediksi memiliki tingkat akurasi SEDANG ({$prediction['confidence_score']}%) - perlu lebih banyak data";
        }
        
        return $insights;
    }
    
    /**
     * Perform advanced risk assessment with early warning
     */
    private function performAdvancedRiskAssessment($data, $prediction)
    {
        $risk_factors = [];
        $risk_score = 0;
        
        // Academic performance risk
        if ($prediction['predicted_average'] < 60) {
            $risk_factors[] = 'Prediksi nilai rata-rata di bawah standar minimal';
            $risk_score += 30;
        }
        
        // Declining trend risk
        if ($prediction['trend_direction'] === 'declining' && $prediction['trend_strength'] > 50) {
            $risk_factors[] = 'Tren penurunan performa yang signifikan';
            $risk_score += 25;
        }
        
        // Inconsistency risk
        if ($prediction['consistency_score'] < 40) {
            $risk_factors[] = 'Performa sangat tidak konsisten';
            $risk_score += 20;
        }
        
        // Subject weakness risk
        if (count($prediction['subject_weaknesses']) > 0) {
            $weak_subjects = count($prediction['subject_weaknesses']);
            if ($weak_subjects >= 3) {
                $risk_factors[] = "Kelemahan pada {$weak_subjects} mata pelajaran";
                $risk_score += 15;
            }
        }
        
        // Volatility risk
        if ($prediction['volatility_index'] > 15) {
            $risk_factors[] = 'Fluktuasi nilai yang tinggi';
            $risk_score += 10;
        }
        
        // Determine risk level
        $risk_level = 'low';
        if ($risk_score >= 60) {
            $risk_level = 'critical';
        } elseif ($risk_score >= 40) {
            $risk_level = 'high';
        } elseif ($risk_score >= 20) {
            $risk_level = 'medium';
        }
        
        return [
            'risk_level' => $risk_level,
            'risk_score' => $risk_score,
            'risk_factors' => $risk_factors,
            'early_warning' => $risk_score >= 40
        ];
    }
    
    /**
     * Generate AI-powered personalized recommendations
     */
    private function generateAIRecommendations($siswa, $data, $prediction, $risk_assessment)
    {
        $recommendations = [];
        
        // Risk-based recommendations
        if ($risk_assessment['risk_level'] === 'critical') {
            $recommendations[] = [
                'priority' => 'urgent',
                'category' => 'intervention',
                'action' => 'Intervensi segera diperlukan - konseling akademik dan bimbingan intensif',
                'timeline' => 'Segera (1-2 hari)'
            ];
        }
        
        // Trend-based recommendations
        if ($prediction['trend_direction'] === 'declining') {
            $recommendations[] = [
                'priority' => 'high',
                'category' => 'academic_support',
                'action' => 'Berikan dukungan akademik tambahan dan identifikasi penyebab penurunan',
                'timeline' => '1 minggu'
            ];
        } elseif ($prediction['trend_direction'] === 'improving') {
            $recommendations[] = [
                'priority' => 'medium',
                'category' => 'motivation',
                'action' => 'Pertahankan momentum positif dengan apresiasi dan tantangan yang sesuai',
                'timeline' => 'Berkelanjutan'
            ];
        }
        
        // Subject-specific recommendations
        if (!empty($prediction['subject_weaknesses'])) {
            foreach ($prediction['subject_weaknesses'] as $subject) {
                $recommendations[] = [
                    'priority' => 'medium',
                    'category' => 'subject_improvement',
                    'action' => "Fokus perbaikan pada mata pelajaran {$subject} - pertimbangkan les tambahan",
                    'timeline' => '2-4 minggu'
                ];
            }
        }
        
        // Consistency-based recommendations
        if ($prediction['consistency_score'] < 60) {
            $recommendations[] = [
                'priority' => 'medium',
                'category' => 'study_habits',
                'action' => 'Bantu siswa mengembangkan rutina belajar yang konsisten',
                'timeline' => '2-3 minggu'
            ];
        }
        
        // Confidence-based recommendations
        if ($prediction['confidence_score'] < 70) {
            $recommendations[] = [
                'priority' => 'low',
                'category' => 'data_collection',
                'action' => 'Tingkatkan frekuensi evaluasi untuk prediksi yang lebih akurat',
                'timeline' => 'Berkelanjutan'
            ];
        }
        
        // Positive reinforcement for strong performance
        if ($prediction['predicted_average'] > 85 && $prediction['consistency_score'] > 80) {
            $recommendations[] = [
                'priority' => 'medium',
                'category' => 'enrichment',
                'action' => 'Berikan tantangan akademik tambahan dan kesempatan pengembangan bakat',
                'timeline' => 'Berkelanjutan'
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Get batch predictions for multiple students (for class/school analysis)
     */
    public function getBatchPredictions($siswa_ids, $options = [])
    {
        $predictions = [];
        $summary = [
            'total_students' => count($siswa_ids),
            'high_risk_count' => 0,
            'medium_risk_count' => 0,
            'low_risk_count' => 0,
            'average_predicted_score' => 0
        ];
        
        $total_predicted_score = 0;
        
        foreach ($siswa_ids as $siswa_id) {
            try {
                $prediction = $this->predictAdvancedAcademicPerformance($siswa_id);
                $predictions[$siswa_id] = $prediction;
                
                // Update summary statistics
                $risk_level = $prediction['risk_assessment']['risk_level'] ?? 'low';
                if (in_array($risk_level, ['critical', 'high'])) {
                    $summary['high_risk_count']++;
                } elseif ($risk_level === 'medium') {
                    $summary['medium_risk_count']++;
                } else {
                    $summary['low_risk_count']++;
                }
                
                $total_predicted_score += $prediction['prediction']['predicted_average'] ?? 0;
                
            } catch (\Exception $e) {
                $predictions[$siswa_id] = [
                    'error' => true,
                    'message' => 'Gagal menganalisis siswa ID: ' . $siswa_id
                ];
            }
        }
        
        $summary['average_predicted_score'] = count($siswa_ids) > 0 ? 
            round($total_predicted_score / count($siswa_ids), 2) : 0;
        
        return [
            'predictions' => $predictions,
            'summary' => $summary,
            'generated_at' => Carbon::now()
        ];
    }
}
