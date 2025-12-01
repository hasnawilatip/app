<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PredictiveAnalyticsService;
use App\Models\Siswa;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PredictiveAnalyticsController extends Controller
{
    protected $analyticsService;
    
    public function __construct(PredictiveAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
        $this->middleware('auth');
    }
    
    /**
     * Display analytics dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $lembaga_id = $user->hasRole('Super Admin') ? null : $user->lembaga_id;
        
        $analytics = $this->analyticsService->getDashboardAnalytics($lembaga_id);
        
        return view('admin.analytics.index', compact('analytics'));
    }
    
    /**
     * Get academic performance prediction for a student
     */
    public function academicPrediction(Request $request, $siswa_id)
    {
        $request->validate([
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id'
        ]);
        
        try {
            $prediction = $this->analyticsService->predictAcademicPerformance(
                $siswa_id, 
                $request->mata_pelajaran_id
            );
            
            return response()->json([
                'success' => true,
                'data' => $prediction
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating prediction: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get payment behavior prediction for a student
     */
    public function paymentPrediction($siswa_id)
    {
        try {
            $prediction = $this->analyticsService->predictPaymentBehavior($siswa_id);
            
            return response()->json([
                'success' => true,
                'data' => $prediction
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating payment prediction: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get attendance pattern analysis for a student
     */
    public function attendancePattern(Request $request, $siswa_id)
    {
        $request->validate([
            'period_months' => 'nullable|integer|min:1|max:12'
        ]);
        
        try {
            $analysis = $this->analyticsService->analyzeAttendancePattern(
                $siswa_id,
                $request->period_months ?? 3
            );
            
            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error analyzing attendance pattern: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get comprehensive student risk analysis
     */
    public function studentRiskAnalysis($siswa_id)
    {
        try {
            $siswa = Siswa::with(['lembaga', 'kelas'])->findOrFail($siswa_id);
            
            $academic = $this->analyticsService->predictAcademicPerformance($siswa_id);
            $payment = $this->analyticsService->predictPaymentBehavior($siswa_id);
            $attendance = $this->analyticsService->analyzeAttendancePattern($siswa_id);
            
            // Calculate overall risk score
            $risk_scores = [
                'academic' => $this->getRiskScore($academic['prediction'] ?? 'unknown'),
                'payment' => $this->getRiskScore($payment['risk_level'] ?? 'unknown'),
                'attendance' => $this->getRiskScore($attendance['risk_level'] ?? 'unknown')
            ];
            
            $overall_risk_score = array_sum($risk_scores) / count($risk_scores);
            $overall_risk_level = $this->getOverallRiskLevel($overall_risk_score);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'siswa' => [
                        'id' => $siswa->id,
                        'nama' => $siswa->nama,
                        'nisn' => $siswa->nisn,
                        'kelas' => $siswa->kelas->nama ?? '-',
                        'lembaga' => $siswa->lembaga->nama ?? '-'
                    ],
                    'academic_analysis' => $academic,
                    'payment_analysis' => $payment,
                    'attendance_analysis' => $attendance,
                    'overall_risk' => [
                        'level' => $overall_risk_level,
                        'score' => round($overall_risk_score, 1),
                        'breakdown' => $risk_scores
                    ],
                    'recommendations' => $this->generateOverallRecommendations($overall_risk_level, $academic, $payment, $attendance)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating risk analysis: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get students at risk report
     */
    public function studentsAtRisk(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'nullable|exists:lembaga,id',
            'risk_type' => 'nullable|in:academic,payment,attendance,overall',
            'risk_level' => 'nullable|in:high,medium,low',
            'limit' => 'nullable|integer|min:10|max:100'
        ]);
        
        try {
            $user = Auth::user();
            $lembaga_id = $request->lembaga_id ?? ($user->hasRole('Super Admin') ? null : $user->lembaga_id);
            
            $query = Siswa::with(['lembaga', 'kelas']);
            
            if ($lembaga_id) {
                $query->where('lembaga_id', $lembaga_id);
            }
            
            $students = $query->limit($request->limit ?? 50)->get();
            
            $at_risk_students = [];
            
            foreach ($students as $siswa) {
                $academic = $this->analyticsService->predictAcademicPerformance($siswa->id);
                $payment = $this->analyticsService->predictPaymentBehavior($siswa->id);
                $attendance = $this->analyticsService->analyzeAttendancePattern($siswa->id);
                
                $risk_scores = [
                    'academic' => $this->getRiskScore($academic['prediction'] ?? 'unknown'),
                    'payment' => $this->getRiskScore($payment['risk_level'] ?? 'unknown'),
                    'attendance' => $this->getRiskScore($attendance['risk_level'] ?? 'unknown')
                ];
                
                $overall_risk_score = array_sum($risk_scores) / count($risk_scores);
                $overall_risk_level = $this->getOverallRiskLevel($overall_risk_score);
                
                // Filter based on request criteria
                $include_student = true;
                
                if ($request->risk_type && $request->risk_level) {
                    switch ($request->risk_type) {
                        case 'academic':
                            $include_student = ($academic['prediction'] ?? 'unknown') === $request->risk_level;
                            break;
                        case 'payment':
                            $include_student = ($payment['risk_level'] ?? 'unknown') === $request->risk_level;
                            break;
                        case 'attendance':
                            $include_student = ($attendance['risk_level'] ?? 'unknown') === $request->risk_level;
                            break;
                        case 'overall':
                            $include_student = $overall_risk_level === $request->risk_level;
                            break;
                    }
                } elseif ($request->risk_level) {
                    $include_student = $overall_risk_level === $request->risk_level;
                }
                
                if ($include_student && ($overall_risk_score >= 2.0 || $request->risk_level)) {
                    $at_risk_students[] = [
                        'siswa' => [
                            'id' => $siswa->id,
                            'nama' => $siswa->nama,
                            'nisn' => $siswa->nisn,
                            'kelas' => $siswa->kelas->nama ?? '-',
                            'lembaga' => $siswa->lembaga->nama ?? '-'
                        ],
                        'risk_analysis' => [
                            'academic' => $academic,
                            'payment' => $payment,
                            'attendance' => $attendance,
                            'overall' => [
                                'level' => $overall_risk_level,
                                'score' => round($overall_risk_score, 1)
                            ]
                        ]
                    ];
                }
            }
            
            // Sort by overall risk score (highest first)
            usort($at_risk_students, function($a, $b) {
                return $b['risk_analysis']['overall']['score'] <=> $a['risk_analysis']['overall']['score'];
            });
            
            return response()->json([
                'success' => true,
                'data' => [
                    'students' => $at_risk_students,
                    'total_analyzed' => $students->count(),
                    'at_risk_count' => count($at_risk_students),
                    'filters' => [
                        'lembaga_id' => $lembaga_id,
                        'risk_type' => $request->risk_type,
                        'risk_level' => $request->risk_level
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating at-risk report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Convert prediction/risk to numerical score
     */
    private function getRiskScore($level)
    {
        $scores = [
            'excellent' => 1,
            'good' => 1.5,
            'average' => 2,
            'at_risk' => 3,
            'low' => 1,
            'medium' => 2,
            'high' => 3,
            'unknown' => 2
        ];
        
        return $scores[$level] ?? 2;
    }
    
    /**
     * Get overall risk level from score
     */
    private function getOverallRiskLevel($score)
    {
        if ($score >= 2.5) {
            return 'high';
        } elseif ($score >= 1.8) {
            return 'medium';
        } else {
            return 'low';
        }
    }
    
    /**
     * Generate overall recommendations
     */
    private function generateOverallRecommendations($overall_risk, $academic, $payment, $attendance)
    {
        $recommendations = [];
        
        if ($overall_risk === 'high') {
            $recommendations[] = '🚨 PERLU PERHATIAN SEGERA!';
            $recommendations[] = 'Lakukan konseling komprehensif dengan siswa dan orang tua';
            $recommendations[] = 'Buat rencana intervensi berkelanjutan';
        }
        
        // Add specific recommendations based on individual risk areas
        if (isset($academic['prediction']) && in_array($academic['prediction'], ['at_risk', 'average'])) {
            $recommendations[] = '📚 Berikan dukungan akademik tambahan';
        }
        
        if (isset($payment['risk_level']) && in_array($payment['risk_level'], ['high', 'medium'])) {
            $recommendations[] = '💰 Monitor dan dukung pembayaran';
        }
        
        if (isset($attendance['risk_level']) && in_array($attendance['risk_level'], ['high', 'medium'])) {
            $recommendations[] = '📅 Tingkatkan motivasi kehadiran';
        }
        
        if (empty($recommendations)) {
            $recommendations[] = '✅ Pertahankan performa yang baik';
            $recommendations[] = '🎯 Lanjutkan monitoring rutin';
        }
        
        return $recommendations;
    }
}
