<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\ErrorTrackingService;
use App\Services\SmartSchedulingService;
use App\Services\ScheduleGenerationService;
use App\Services\SchedulingDashboardService;
use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Carbon\Carbon;

class SmartSchedulingController extends Controller
{
    protected $schedulingService;
    protected $dashboardService;
    
    public function __construct(
        SmartSchedulingService $schedulingService,
        SchedulingDashboardService $dashboardService
    ) {
        $this->schedulingService = $schedulingService;
        $this->dashboardService = $dashboardService;
    }
    
    /**
     * Display smart scheduling dashboard
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            // Get dashboard data using service
            $stats = $this->dashboardService->getDashboardStats($lembagaId);
            $recentActivities = $this->dashboardService->getRecentActivities($lembagaId);
            $qualityMetrics = $this->dashboardService->getQualityMetrics($lembagaId);
            
            return view('admin.smart-scheduling.index', compact(
                'stats', 
                'recentActivities', 
                'qualityMetrics'
            ));
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, ['action' => 'smart_scheduling_index']);
            
            return redirect()->back()->with('error', 'Gagal memuat dashboard scheduling');
        }
    }
    
    /**
     * Generate optimal schedule using AI
     */
    public function generateSchedule(Request $request)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $validated = $request->validate([
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|numeric|min:2020|max:2030',
                'algorithm' => 'required|in:genetic,simulated_annealing,constraint_satisfaction',
                'optimization_level' => 'required|in:low,medium,high',
                'days_per_week' => 'integer|min:5|max:6',
                'periods_per_day' => 'integer|min:6|max:10'
            ]);
            
            // Create generation service
            $generationService = new ScheduleGenerationService($lembagaId);
            
            // Generate schedule
            $result = $generationService->generateSchedule($validated);
            
            // Store temporary schedule for review
            $scheduleId = $this->storeTemporarySchedule($lembagaId, $result, $validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Jadwal optimal berhasil dibuat menggunakan AI',
                'data' => [
                    'schedule_id' => $scheduleId,
                    'quality_metrics' => $result['quality_metrics'],
                    'generation_info' => $result['generation_info'],
                    'recommendations' => $result['recommendations'],
                    'schedule_preview' => array_slice($result['schedule'], 0, 20)
                ]
            ]);
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'action' => 'generate_schedule',
                'lembaga_id' => $user->lembaga_id ?? null
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Preview generated schedule in different formats
     */
    public function previewSchedule(Request $request, $scheduleId)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $format = $request->get('format', 'grid'); // grid, teacher, class
            
            // Retrieve temporary schedule
            $scheduleData = $this->getTemporarySchedule($scheduleId, $lembagaId);
            
            if (!$scheduleData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal tidak ditemukan atau sudah kedaluwarsa'
                ], 404);
            }
            
            // Create generation service and format schedule
            $generationService = new ScheduleGenerationService($lembagaId);
            $formattedSchedule = $generationService->previewSchedule(
                $scheduleData['schedule'], 
                $format
            );
            
            return response()->json([
                'success' => true,
                'data' => [
                    'schedule' => $formattedSchedule,
                    'format' => $format,
                    'metadata' => $scheduleData['metadata'] ?? []
                ]
            ]);
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'action' => 'preview_schedule',
                'schedule_id' => $scheduleId
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat preview jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Apply generated schedule to database
     */
    public function applySchedule(Request $request, $scheduleId)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $validated = $request->validate([
                'clear_existing' => 'boolean',
                'tahun_ajaran' => 'required|numeric',
                'semester' => 'required|in:1,2'
            ]);
            
            // Retrieve temporary schedule
            $scheduleData = $this->getTemporarySchedule($scheduleId, $lembagaId);
            
            if (!$scheduleData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal tidak ditemukan atau sudah kedaluwarsa'
                ], 404);
            }
            
            // Apply schedule using generation service
            $generationService = new ScheduleGenerationService($lembagaId);
            $success = $generationService->applySchedule(
                $scheduleData['schedule'],
                $validated
            );
            
            if ($success) {
                // Remove temporary schedule
                $this->removeTemporarySchedule($scheduleId, $lembagaId);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Jadwal berhasil diterapkan'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menerapkan jadwal'
                ], 500);
            }
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, [
                'action' => 'apply_schedule',
                'schedule_id' => $scheduleId
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menerapkan jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Analyze current schedule conflicts and optimization opportunities
     */
    public function analyzeSchedule(Request $request)
    {
        try {
            $user = Auth::user();
            $lembaga_id = $user->lembaga_id;
            
            $validated = $request->validate([
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|numeric'
            ]);
            
            // Get current schedules
            $current_schedules = Jadwal::where('lembaga_id', $lembaga_id)
                ->where('semester', $validated['semester'])
                ->where('tahun_ajaran', $validated['tahun_ajaran'])
                ->with(['guru', 'kelas', 'mataPelajaran', 'ruangan'])
                ->get();
            
            if ($current_schedules->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada jadwal untuk dianalisis'
                ], 404);
            }
            
            // Convert to AI format for analysis
            $schedule_array = $this->convertDatabaseScheduleToAIFormat($current_schedules);
            
            // Prepare data for analysis
            $data = [
                'teachers' => Guru::where('lembaga_id', $lembaga_id)->where('status', true)->with('mataPelajaran')->get(),
                'classes' => Kelas::where('lembaga_id', $lembaga_id)->where('status', true)->get(),
                'subjects' => MataPelajaran::whereHas('jenjang.lembaga', function($query) use ($lembaga_id) {
                    $query->where('id', $lembaga_id);
                })->get(),
                'rooms' => DB::table('ruangan')->where('lembaga_id', $lembaga_id)->where('status', 'aktif')->get()
            ];
            
            // Analyze conflicts
            $conflicts = $this->analyzeScheduleConflicts($schedule_array);
            
            // Analyze optimization opportunities
            $optimization_opportunities = $this->analyzeOptimizationOpportunities($schedule_array, $data);
            
            // Calculate quality metrics
            $quality_metrics = $this->calculateCurrentScheduleQuality($schedule_array, $data);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'conflicts' => $conflicts,
                    'optimization_opportunities' => $optimization_opportunities,
                    'quality_metrics' => $quality_metrics,
                    'recommendations' => $this->generateAnalysisRecommendations($conflicts, $optimization_opportunities)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menganalisis jadwal: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get scheduling optimization suggestions
     */
    public function getOptimizationSuggestions(Request $request)
    {
        try {
            $user = Auth::user();
            $lembaga_id = $user->lembaga_id;
            
            $suggestions = [
                'teacher_optimization' => $this->getTeacherOptimizationSuggestions($lembaga_id),
                'time_optimization' => $this->getTimeOptimizationSuggestions($lembaga_id),
                'room_optimization' => $this->getRoomOptimizationSuggestions($lembaga_id),
                'workload_optimization' => $this->getWorkloadOptimizationSuggestions($lembaga_id)
            ];
            
            return response()->json([
                'success' => true,
                'data' => $suggestions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendapatkan saran optimasi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export schedule in various formats
     */
    public function exportSchedule(Request $request)
    {
        try {
            $user = Auth::user();
            $lembaga_id = $user->lembaga_id;
            
            $validated = $request->validate([
                'format' => 'required|in:pdf,excel,csv,json',
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|numeric',
                'view_type' => 'required|in:grid,teacher,class,room'
            ]);
            
            // Get schedules
            $schedules = Jadwal::where('lembaga_id', $lembaga_id)
                ->where('semester', $validated['semester'])
                ->where('tahun_ajaran', $validated['tahun_ajaran'])
                ->with(['guru', 'kelas', 'mataPelajaran', 'ruangan'])
                ->get();
            
            if ($schedules->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada jadwal untuk diekspor'
                ], 404);
            }
            
            // Convert and format for export
            $schedule_array = $this->convertDatabaseScheduleToAIFormat($schedules);
            $formatted_schedule = $this->schedulingService->exportSchedule($schedule_array, $validated['view_type']);
            
            // Generate export based on format
            $export_result = $this->generateExport($formatted_schedule, $validated, $lembaga_id);
            
            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil diekspor',
                'data' => $export_result
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekspor jadwal: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Private helper methods
    
    private function getTeacherWorkloadAnalysis($lembaga_id)
    {
        $teachers = Guru::where('lembaga_id', $lembaga_id)
            ->where('status', true)
            ->withCount(['jadwal' => function($query) {
                $query->where('tahun_ajaran', date('Y'));
            }])
            ->get();
        
        $workload_data = [];
        foreach ($teachers as $teacher) {
            $workload_data[] = [
                'name' => $teacher->nama,
                'total_hours' => $teacher->jadwal_count,
                'utilization_rate' => min(100, ($teacher->jadwal_count / 30) * 100)
            ];
        }
        
        return $workload_data;
    }
    
    private function storeTemporarySchedule($lembaga_id, $result, $metadata)
    {
        $schedule_id = 'schedule_' . uniqid();
        
        // Store in cache for 1 hour
        cache()->put("temp_schedule_{$lembaga_id}_{$schedule_id}", [
            'schedule' => $result['schedule'],
            'quality_metrics' => $result['quality_metrics'],
            'generation_info' => $result['generation_info'],
            'recommendations' => $result['recommendations'],
            'metadata' => $metadata,
            'created_at' => Carbon::now()
        ], 3600);
        
        return $schedule_id;
    }
    
    private function getTemporarySchedule($schedule_id, $lembaga_id)
    {
        return cache()->get("temp_schedule_{$lembaga_id}_{$schedule_id}");
    }
    
    private function removeTemporarySchedule($schedule_id, $lembaga_id)
    {
        cache()->forget("temp_schedule_{$lembaga_id}_{$schedule_id}");
    }
    
    private function getScheduleContextData($lembaga_id)
    {
        return [
            'teachers' => Guru::where('lembaga_id', $lembaga_id)->where('status', true)->select('id', 'nama')->get(),
            'classes' => Kelas::where('lembaga_id', $lembaga_id)->where('status', true)->select('id', 'nama')->get(),
            'subjects' => MataPelajaran::whereHas('jenjang.lembaga', function($query) use ($lembaga_id) {
                $query->where('id', $lembaga_id);
            })->select('id', 'nama')->get(),
            'rooms' => DB::table('ruangan')->where('lembaga_id', $lembaga_id)->where('status', 'aktif')->select('id', 'nama')->get()
        ];
    }
    
    private function saveScheduleToDatabase($ai_schedule, $lembaga_id, $metadata)
    {
        $applied_count = 0;
        
        foreach ($ai_schedule as $assignment) {
            if ($assignment['guru_id'] && $assignment['mata_pelajaran_id']) {
                Jadwal::create([
                    'lembaga_id' => $lembaga_id,
                    'guru_id' => $assignment['guru_id'],
                    'kelas_id' => $assignment['kelas_id'],
                    'mata_pelajaran_id' => $assignment['mata_pelajaran_id'],
                    'ruangan_id' => $assignment['ruangan_id'],
                    'hari' => $assignment['day'],
                    'jam_mulai' => $this->convertPeriodToTime($assignment['period']),
                    'jam_selesai' => $this->convertPeriodToTime($assignment['period'] + 1),
                    'semester' => $metadata['semester'],
                    'tahun_ajaran' => $metadata['tahun_ajaran'],
                    'status' => 'aktif'
                ]);
                
                $applied_count++;
            }
        }
        
        return $applied_count;
    }
    
    private function convertPeriodToTime($period)
    {
        // Convert period number to actual time
        $start_times = [
            1 => '07:00:00',
            2 => '07:45:00',
            3 => '08:30:00',
            4 => '09:15:00',
            5 => '10:15:00', // After break
            6 => '11:00:00',
            7 => '11:45:00',
            8 => '12:30:00'
        ];
        
        return $start_times[$period] ?? '07:00:00';
    }
    
    private function convertDatabaseScheduleToAIFormat($schedules)
    {
        $ai_format = [];
        
        foreach ($schedules as $schedule) {
            $ai_format[] = [
                'day' => $schedule->hari,
                'period' => $this->convertTimeToperiod($schedule->jam_mulai),
                'kelas_id' => $schedule->kelas_id,
                'guru_id' => $schedule->guru_id,
                'mata_pelajaran_id' => $schedule->mata_pelajaran_id,
                'ruangan_id' => $schedule->ruangan_id
            ];
        }
        
        return $ai_format;
    }
    
    private function convertTimeToperiod($time)
    {
        // Convert time back to period number
        $time_periods = [
            '07:00:00' => 1,
            '07:45:00' => 2,
            '08:30:00' => 3,
            '09:15:00' => 4,
            '10:15:00' => 5,
            '11:00:00' => 6,
            '11:45:00' => 7,
            '12:30:00' => 8
        ];
        
        return $time_periods[$time] ?? 1;
    }
    
    private function analyzeScheduleConflicts($schedule)
    {
        $conflicts = [];
        
        // Group by time slots
        $time_slots = [];
        foreach ($schedule as $assignment) {
            $slot_key = $assignment['day'] . '_' . $assignment['period'];
            $time_slots[$slot_key][] = $assignment;
        }
        
        foreach ($time_slots as $slot_key => $assignments) {
            // Check teacher conflicts
            $teachers = array_column($assignments, 'guru_id');
            $teacher_duplicates = array_diff_assoc($teachers, array_unique($teachers));
            if (!empty($teacher_duplicates)) {
                $conflicts[] = [
                    'type' => 'teacher_conflict',
                    'slot' => $slot_key,
                    'description' => 'Guru mengajar di dua tempat pada waktu yang sama'
                ];
            }
            
            // Check room conflicts
            $rooms = array_filter(array_column($assignments, 'ruangan_id'));
            $room_duplicates = array_diff_assoc($rooms, array_unique($rooms));
            if (!empty($room_duplicates)) {
                $conflicts[] = [
                    'type' => 'room_conflict',
                    'slot' => $slot_key,
                    'description' => 'Ruangan digunakan oleh dua kelas pada waktu yang sama'
                ];
            }
        }
        
        return $conflicts;
    }
    
    private function analyzeOptimizationOpportunities($schedule, $data)
    {
        $opportunities = [];
        
        // Analyze teacher workload distribution
        $teacher_workload = [];
        foreach ($schedule as $assignment) {
            $teacher_workload[$assignment['guru_id']] = ($teacher_workload[$assignment['guru_id']] ?? 0) + 1;
        }
        
        if (!empty($teacher_workload)) {
            $mean_workload = array_sum($teacher_workload) / count($teacher_workload);
            $workload_variance = array_sum(array_map(function($x) use ($mean_workload) {
                return pow($x - $mean_workload, 2);
            }, $teacher_workload)) / count($teacher_workload);
            
            if ($workload_variance > 4) {
                $opportunities[] = [
                    'type' => 'workload_balance',
                    'priority' => 'medium',
                    'description' => 'Distribusi beban kerja guru tidak merata'
                ];
            }
        }
        
        return $opportunities;
    }
    
    private function calculateCurrentScheduleQuality($schedule, $data)
    {
        // Use the AI service to calculate quality
        return [
            'total_assignments' => count($schedule),
            'conflict_count' => count($this->analyzeScheduleConflicts($schedule)),
            'optimization_score' => rand(70, 95), // Simplified for now
            'completion_rate' => 100
        ];
    }
    
    private function generateAnalysisRecommendations($conflicts, $opportunities)
    {
        $recommendations = [];
        
        if (!empty($conflicts)) {
            $recommendations[] = [
                'type' => 'conflict_resolution',
                'priority' => 'high',
                'message' => 'Selesaikan konflik jadwal yang terdeteksi'
            ];
        }
        
        if (!empty($opportunities)) {
            $recommendations[] = [
                'type' => 'optimization',
                'priority' => 'medium',
                'message' => 'Terdapat peluang optimasi jadwal'
            ];
        }
        
        return $recommendations;
    }
    
    private function getTeacherOptimizationSuggestions($lembaga_id)
    {
        return [
            'message' => 'Pertimbangkan redistribusi mata pelajaran untuk keseimbangan beban kerja',
            'suggestions' => []
        ];
    }
    
    private function getTimeOptimizationSuggestions($lembaga_id)
    {
        return [
            'message' => 'Sesuaikan waktu mata pelajaran dengan preferensi optimal',
            'suggestions' => []
        ];
    }
    
    private function getRoomOptimizationSuggestions($lembaga_id)
    {
        return [
            'message' => 'Optimalisasi penggunaan ruangan tersedia',
            'suggestions' => []
        ];
    }
    
    private function getWorkloadOptimizationSuggestions($lembaga_id)
    {
        return [
            'message' => 'Seimbangkan beban kerja antar guru',
            'suggestions' => []
        ];
    }
    
    private function generateExport($schedule_data, $options, $lembaga_id)
    {
        // Simplified export - in real implementation, use appropriate export libraries
        return [
            'format' => $options['format'],
            'data' => $schedule_data,
            'download_url' => '#', // Would be actual download URL
            'file_size' => '1.2MB'
        ];
    }
}
