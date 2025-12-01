<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SmartSchedulingService;
use App\Services\SchedulingDashboardService;
use App\Services\ScheduleGenerationService;
use App\Services\ErrorTrackingService;
use App\Http\Requests\GenerateScheduleRequest;
use App\Http\Requests\ApplyScheduleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SmartSchedulingControllerOptimized extends Controller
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
    public function generateSchedule(GenerateScheduleRequest $request)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $validated = $request->validated();
            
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
            
            $format = $request->get('format', 'grid');
            
            $scheduleData = $this->getTemporarySchedule($scheduleId, $lembagaId);
            
            if (!$scheduleData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal tidak ditemukan atau sudah kedaluwarsa'
                ], 404);
            }
            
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
    public function applySchedule(ApplyScheduleRequest $request, $scheduleId)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $validated = $request->validated();
            
            $scheduleData = $this->getTemporarySchedule($scheduleId, $lembagaId);
            
            if (!$scheduleData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal tidak ditemukan atau sudah kedaluwarsa'
                ], 404);
            }
            
            $generationService = new ScheduleGenerationService($lembagaId);
            $success = $generationService->applySchedule(
                $scheduleData['schedule'],
                $validated
            );
            
            if ($success) {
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
     * Get available teachers for scheduling
     */
    public function getAvailableTeachers(Request $request)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $filters = $request->only(['mata_pelajaran_id', 'day', 'jam_mulai', 'jam_selesai']);
            
            $teachers = $this->dashboardService->getAvailableTeachers($lembagaId, $filters);
            
            return response()->json([
                'success' => true,
                'data' => $teachers
            ]);
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, ['action' => 'get_available_teachers']);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data guru: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available rooms for scheduling
     */
    public function getAvailableRooms(Request $request)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $filters = $request->only(['day', 'jam_mulai', 'jam_selesai', 'capacity']);
            
            $rooms = $this->dashboardService->getAvailableRooms($lembagaId, $filters);
            
            return response()->json([
                'success' => true,
                'data' => $rooms
            ]);
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, ['action' => 'get_available_rooms']);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data ruangan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear scheduling cache
     */
    public function clearCache(Request $request)
    {
        try {
            $user = Auth::user();
            $lembagaId = $user->lembaga_id;
            
            $this->dashboardService->clearCache($lembagaId);
            
            return response()->json([
                'success' => true,
                'message' => 'Cache scheduling berhasil dibersihkan'
            ]);
            
        } catch (\Exception $e) {
            ErrorTrackingService::track($e, ['action' => 'clear_scheduling_cache']);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache: ' . $e->getMessage()
            ], 500);
        }
    }

    // Private helper methods

    private function storeTemporarySchedule(int $lembagaId, array $result, array $metadata): string
    {
        $scheduleId = 'schedule_' . $lembagaId . '_' . time() . '_' . rand(1000, 9999);
        
        Cache::put($scheduleId, [
            'schedule' => $result['schedule'],
            'metadata' => $metadata,
            'lembaga_id' => $lembagaId,
            'created_at' => now()
        ], 3600); // 1 hour
        
        return $scheduleId;
    }

    private function getTemporarySchedule(string $scheduleId, int $lembagaId): ?array
    {
        $scheduleData = Cache::get($scheduleId);
        
        if (!$scheduleData || $scheduleData['lembaga_id'] !== $lembagaId) {
            return null;
        }
        
        return $scheduleData;
    }

    private function removeTemporarySchedule(string $scheduleId, int $lembagaId): void
    {
        $scheduleData = $this->getTemporarySchedule($scheduleId, $lembagaId);
        
        if ($scheduleData) {
            Cache::forget($scheduleId);
        }
    }
}
