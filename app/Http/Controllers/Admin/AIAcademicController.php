<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AIAcademicPredictionService;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AIAcademicController extends Controller
{
    protected $aiPredictionService;
    
    public function __construct(AIAcademicPredictionService $aiPredictionService)
    {
        $this->aiPredictionService = $aiPredictionService;
        $this->middleware('auth');
    }
    
    /**
     * Display AI Academic Dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $lembaga_id = $user->hasRole('Super Admin') ? null : $user->lembaga_id;
        
        // Get recent AI predictions cache summary
        $recent_predictions = $this->getRecentPredictionsSummary($lembaga_id);
        
        // Get class performance overview
        $class_overview = $this->getClassPerformanceOverview($lembaga_id);
        
        return view('admin.ai-academic.index', compact('recent_predictions', 'class_overview'));
    }
    
    /**
     * Get AI prediction for specific student
     */
    public function predictStudent(Request $request, $siswa_id)
    {
        $request->validate([
            'prediction_period' => 'nullable|integer|min:1|max:12'
        ]);
        
        try {
            $prediction = $this->aiPredictionService->predictAdvancedAcademicPerformance(
                $siswa_id,
                $request->prediction_period ?? 6
            );
            
            return response()->json([
                'success' => true,
                'data' => $prediction
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating AI prediction: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get batch predictions for a class
     */
    public function predictClass(Request $request, $kelas_id)
    {
        $request->validate([
            'prediction_period' => 'nullable|integer|min:1|max:12'
        ]);
        
        try {
            $kelas = Kelas::with(['siswa' => function($query) {
                $query->where('status_aktif', true);
            }])->findOrFail($kelas_id);
            
            $siswa_ids = $kelas->siswa->pluck('id')->toArray();
            
            if (empty($siswa_ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada siswa aktif di kelas ini'
                ], 404);
            }
            
            $batch_predictions = $this->aiPredictionService->getBatchPredictions($siswa_ids);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'kelas_info' => [
                        'id' => $kelas->id,
                        'nama' => $kelas->nama,
                        'lembaga' => $kelas->lembaga->nama ?? '-'
                    ],
                    'predictions' => $batch_predictions
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating class predictions: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get AI insights and recommendations dashboard
     */
    public function insights(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'nullable|exists:lembaga,id',
            'kelas_id' => 'nullable|exists:kelas,id',
            'risk_level' => 'nullable|in:critical,high,medium,low',
            'limit' => 'nullable|integer|min:10|max:100'
        ]);
        
        try {
            $user = Auth::user();
            $lembaga_id = $request->lembaga_id ?? ($user->hasRole('Super Admin') ? null : $user->lembaga_id);
            
            // Build query for students
            $query = Siswa::with(['kelas', 'lembaga'])
                ->where('status_aktif', true);
                
            if ($lembaga_id) {
                $query->whereHas('kelas', function($q) use ($lembaga_id) {
                    $q->where('lembaga_id', $lembaga_id);
                });
            }
            
            if ($request->kelas_id) {
                $query->where('kelas_id', $request->kelas_id);
            }
            
            $students = $query->limit($request->limit ?? 50)->get();
            $siswa_ids = $students->pluck('id')->toArray();
            
            // Get batch AI predictions
            $batch_predictions = $this->aiPredictionService->getBatchPredictions($siswa_ids);
            
            // Filter by risk level if specified
            $filtered_predictions = [];
            if ($request->risk_level) {
                foreach ($batch_predictions['predictions'] as $siswa_id => $prediction) {
                    if (isset($prediction['risk_assessment']['risk_level']) && 
                        $prediction['risk_assessment']['risk_level'] === $request->risk_level) {
                        $filtered_predictions[$siswa_id] = $prediction;
                    }
                }
            } else {
                $filtered_predictions = $batch_predictions['predictions'];
            }
            
            // Generate insights summary
            $insights_summary = $this->generateInsightsSummary($filtered_predictions);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => $batch_predictions['summary'],
                    'insights' => $insights_summary,
                    'predictions' => $filtered_predictions,
                    'filters' => [
                        'lembaga_id' => $lembaga_id,
                        'kelas_id' => $request->kelas_id,
                        'risk_level' => $request->risk_level
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating AI insights: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get trending academic patterns using AI analysis
     */
    public function trendingPatterns(Request $request)
    {
        $request->validate([
            'period_months' => 'nullable|integer|min:1|max:24',
            'pattern_type' => 'nullable|in:improvement,decline,consistency,volatility'
        ]);
        
        try {
            $user = Auth::user();
            $lembaga_id = $user->hasRole('Super Admin') ? null : $user->lembaga_id;
            
            // Get students for analysis
            $query = Siswa::with(['kelas', 'lembaga'])
                ->where('status_aktif', true);
                
            if ($lembaga_id) {
                $query->whereHas('kelas', function($q) use ($lembaga_id) {
                    $q->where('lembaga_id', $lembaga_id);
                });
            }
            
            $students = $query->limit(100)->get(); // Limit for performance
            $siswa_ids = $students->pluck('id')->toArray();
            
            // Get batch predictions for pattern analysis
            $batch_predictions = $this->aiPredictionService->getBatchPredictions($siswa_ids);
            
            // Analyze patterns
            $patterns = $this->analyzeAcademicPatterns($batch_predictions['predictions'], $request->pattern_type);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'patterns' => $patterns,
                    'analysis_period' => $request->period_months ?? 6,
                    'total_students_analyzed' => count($siswa_ids)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error analyzing patterns: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export AI predictions report
     */
    public function exportReport(Request $request)
    {
        $request->validate([
            'format' => 'required|in:pdf,excel,csv',
            'lembaga_id' => 'nullable|exists:lembaga,id',
            'kelas_id' => 'nullable|exists:kelas,id',
            'include_recommendations' => 'nullable|boolean'
        ]);
        
        try {
            // Implementation would depend on export library (Laravel Excel, etc.)
            // For now, return JSON format
            
            $user = Auth::user();
            $lembaga_id = $request->lembaga_id ?? ($user->hasRole('Super Admin') ? null : $user->lembaga_id);
            
            $query = Siswa::with(['kelas', 'lembaga'])
                ->where('status_aktif', true);
                
            if ($lembaga_id) {
                $query->whereHas('kelas', function($q) use ($lembaga_id) {
                    $q->where('lembaga_id', $lembaga_id);
                });
            }
            
            if ($request->kelas_id) {
                $query->where('kelas_id', $request->kelas_id);
            }
            
            $students = $query->get();
            $siswa_ids = $students->pluck('id')->toArray();
            
            $batch_predictions = $this->aiPredictionService->getBatchPredictions($siswa_ids);
            
            // Format for export
            $export_data = $this->formatForExport($batch_predictions, $request->include_recommendations);
            
            return response()->json([
                'success' => true,
                'data' => $export_data,
                'format' => $request->format,
                'generated_at' => now()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error exporting report: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get recent predictions summary for dashboard
     */
    private function getRecentPredictionsSummary($lembaga_id)
    {
        // This would typically come from a cache or summary table
        // For now, return sample data structure
        return [
            'total_predictions_today' => 25,
            'high_risk_students' => 8,
            'improvement_trend_students' => 15,
            'accuracy_rate' => 87.5,
            'last_update' => now()
        ];
    }
    
    /**
     * Get class performance overview
     */
    private function getClassPerformanceOverview($lembaga_id)
    {
        $query = Kelas::with(['lembaga']);
        
        if ($lembaga_id) {
            $query->where('lembaga_id', $lembaga_id);
        }
        
        $classes = $query->where('status', true)->limit(10)->get();
        
        $overview = [];
        foreach ($classes as $kelas) {
            $overview[] = [
                'kelas_id' => $kelas->id,
                'nama' => $kelas->nama,
                'lembaga' => $kelas->lembaga->nama ?? '-',
                'total_siswa' => $kelas->siswa()->where('status_aktif', true)->count(),
                'predicted_average' => rand(70, 90), // Sample data
                'risk_students' => rand(0, 5) // Sample data
            ];
        }
        
        return $overview;
    }
    
    /**
     * Generate insights summary from predictions
     */
    private function generateInsightsSummary($predictions)
    {
        $insights = [
            'common_strengths' => [],
            'common_weaknesses' => [],
            'trending_subjects' => [],
            'actionable_recommendations' => []
        ];
        
        $subject_performance = [];
        $all_recommendations = [];
        
        foreach ($predictions as $prediction) {
            if (isset($prediction['prediction']['subject_strengths'])) {
                foreach ($prediction['prediction']['subject_strengths'] as $subject) {
                    $subject_performance[$subject]['strengths'] = ($subject_performance[$subject]['strengths'] ?? 0) + 1;
                }
            }
            
            if (isset($prediction['prediction']['subject_weaknesses'])) {
                foreach ($prediction['prediction']['subject_weaknesses'] as $subject) {
                    $subject_performance[$subject]['weaknesses'] = ($subject_performance[$subject]['weaknesses'] ?? 0) + 1;
                }
            }
            
            if (isset($prediction['recommendations'])) {
                foreach ($prediction['recommendations'] as $rec) {
                    $all_recommendations[] = $rec;
                }
            }
        }
        
        // Find most common strengths and weaknesses
        $insights['common_strengths'] = array_keys(array_slice(
            array_map(function($data) { return $data['strengths'] ?? 0; }, $subject_performance), 
            0, 3, true
        ));
        
        $insights['common_weaknesses'] = array_keys(array_slice(
            array_map(function($data) { return $data['weaknesses'] ?? 0; }, $subject_performance), 
            0, 3, true
        ));
        
        // Group recommendations by category
        $recommendation_categories = [];
        foreach ($all_recommendations as $rec) {
            $category = $rec['category'] ?? 'general';
            if (!isset($recommendation_categories[$category])) {
                $recommendation_categories[$category] = 0;
            }
            $recommendation_categories[$category]++;
        }
        
        arsort($recommendation_categories);
        $insights['actionable_recommendations'] = array_keys(array_slice($recommendation_categories, 0, 5));
        
        return $insights;
    }
    
    /**
     * Analyze academic patterns from predictions
     */
    private function analyzeAcademicPatterns($predictions, $pattern_type = null)
    {
        $patterns = [
            'improvement_patterns' => [],
            'decline_patterns' => [],
            'consistency_patterns' => [],
            'volatility_patterns' => []
        ];
        
        foreach ($predictions as $siswa_id => $prediction) {
            if (isset($prediction['prediction'])) {
                $pred = $prediction['prediction'];
                
                // Improvement patterns
                if ($pred['trend_direction'] === 'improving' && $pred['trend_strength'] > 60) {
                    $patterns['improvement_patterns'][] = [
                        'siswa_id' => $siswa_id,
                        'trend_strength' => $pred['trend_strength'],
                        'predicted_average' => $pred['predicted_average']
                    ];
                }
                
                // Decline patterns
                if ($pred['trend_direction'] === 'declining' && $pred['trend_strength'] > 60) {
                    $patterns['decline_patterns'][] = [
                        'siswa_id' => $siswa_id,
                        'trend_strength' => $pred['trend_strength'],
                        'predicted_average' => $pred['predicted_average']
                    ];
                }
                
                // Consistency patterns
                if ($pred['consistency_score'] > 80) {
                    $patterns['consistency_patterns'][] = [
                        'siswa_id' => $siswa_id,
                        'consistency_score' => $pred['consistency_score'],
                        'predicted_average' => $pred['predicted_average']
                    ];
                }
                
                // Volatility patterns
                if ($pred['volatility_index'] > 20) {
                    $patterns['volatility_patterns'][] = [
                        'siswa_id' => $siswa_id,
                        'volatility_index' => $pred['volatility_index'],
                        'predicted_average' => $pred['predicted_average']
                    ];
                }
            }
        }
        
        // Filter by specific pattern type if requested
        if ($pattern_type) {
            return [$pattern_type . '_patterns' => $patterns[$pattern_type . '_patterns'] ?? []];
        }
        
        return $patterns;
    }
    
    /**
     * Format predictions data for export
     */
    private function formatForExport($batch_predictions, $include_recommendations = false)
    {
        $export_data = [];
        
        foreach ($batch_predictions['predictions'] as $siswa_id => $prediction) {
            if (isset($prediction['siswa_info'])) {
                $row = [
                    'siswa_id' => $siswa_id,
                    'nama' => $prediction['siswa_info']['nama'],
                    'kelas' => $prediction['siswa_info']['kelas'],
                    'lembaga' => $prediction['siswa_info']['lembaga'],
                    'predicted_average' => $prediction['prediction']['predicted_average'] ?? 0,
                    'confidence_score' => $prediction['prediction']['confidence_score'] ?? 0,
                    'trend_direction' => $prediction['prediction']['trend_direction'] ?? 'unknown',
                    'risk_level' => $prediction['risk_assessment']['risk_level'] ?? 'unknown',
                    'risk_score' => $prediction['risk_assessment']['risk_score'] ?? 0
                ];
                
                if ($include_recommendations && isset($prediction['recommendations'])) {
                    $recommendations_text = [];
                    foreach ($prediction['recommendations'] as $rec) {
                        $recommendations_text[] = $rec['action'] ?? '';
                    }
                    $row['recommendations'] = implode('; ', $recommendations_text);
                }
                
                $export_data[] = $row;
            }
        }
        
        return [
            'summary' => $batch_predictions['summary'],
            'data' => $export_data
        ];
    }
}
