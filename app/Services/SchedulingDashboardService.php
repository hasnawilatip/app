<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SchedulingDashboardService
{
    /**
     * Get dashboard statistics for smart scheduling
     */
    public function getDashboardStats(int $lembagaId): array
    {
        return Cache::remember("scheduling_stats_{$lembagaId}", 1800, function () use ($lembagaId) {
            return [
                'total_teachers' => $this->getActiveTeachersCount($lembagaId),
                'total_classes' => $this->getActiveClassesCount($lembagaId),
                'total_subjects' => $this->getSubjectsCount($lembagaId),
                'total_rooms' => $this->getActiveRoomsCount($lembagaId),
                'current_schedules' => $this->getCurrentSchedulesCount($lembagaId),
                'scheduling_conflicts' => $this->getConflictsCount($lembagaId),
                'completion_rate' => $this->getSchedulingCompletionRate($lembagaId)
            ];
        });
    }

    /**
     * Get recent scheduling activities
     */
    public function getRecentActivities(int $lembagaId, int $limit = 10): array
    {
        return Cache::remember("scheduling_activities_{$lembagaId}", 900, function () use ($lembagaId, $limit) {
            return DB::table('jadwal')
                ->select([
                    'jadwal.id',
                    'jadwal.created_at',
                    'jadwal.updated_at',
                    'kelas.nama as kelas_nama',
                    'mata_pelajarans.nama as mata_pelajaran_nama',
                    'users.name as guru_nama'
                ])
                ->join('kelas', 'jadwal.kelas_id', '=', 'kelas.id')
                ->join('mata_pelajarans', 'jadwal.mata_pelajaran_id', '=', 'mata_pelajarans.id')
                ->join('users', 'jadwal.guru_id', '=', 'users.id')
                ->where('jadwal.lembaga_id', $lembagaId)
                ->orderBy('jadwal.updated_at', 'desc')
                ->limit($limit)
                ->get()
                ->toArray();
        });
    }

    /**
     * Get scheduling quality metrics
     */
    public function getQualityMetrics(int $lembagaId): array
    {
        return Cache::remember("scheduling_quality_{$lembagaId}", 3600, function () use ($lembagaId) {
            $totalSchedules = $this->getCurrentSchedulesCount($lembagaId);
            $conflicts = $this->getConflictsCount($lembagaId);
            $teacherWorkload = $this->getTeacherWorkloadBalance($lembagaId);
            $roomUtilization = $this->getRoomUtilization($lembagaId);

            return [
                'conflict_rate' => $totalSchedules > 0 ? round(($conflicts / $totalSchedules) * 100, 2) : 0,
                'teacher_workload_balance' => $teacherWorkload,
                'room_utilization' => $roomUtilization,
                'schedule_density' => $this->getScheduleDensity($lembagaId),
                'peak_hours' => $this->getPeakHours($lembagaId)
            ];
        });
    }

    /**
     * Get available teachers for scheduling
     */
    public function getAvailableTeachers(int $lembagaId, array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "available_teachers_{$lembagaId}_" . md5(serialize($filters));
        
        return Cache::remember($cacheKey, 1800, function () use ($lembagaId, $filters) {
            $query = Guru::where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->with(['user', 'mataPelajaran']);

            // Apply filters
            if (!empty($filters['mata_pelajaran_id'])) {
                $query->whereHas('mataPelajaran', function ($q) use ($filters) {
                    $q->where('mata_pelajarans.id', $filters['mata_pelajaran_id']);
                });
            }

            if (!empty($filters['day'])) {
                // Filter teachers available on specific day
                $query->whereDoesntHave('jadwal', function ($q) use ($filters) {
                    $q->where('hari', $filters['day'])
                      ->where('jam_mulai', '<=', $filters['jam_mulai'] ?? '23:59')
                      ->where('jam_selesai', '>=', $filters['jam_selesai'] ?? '00:00');
                });
            }

            return $query->get();
        });
    }

    /**
     * Get available classrooms
     */
    public function getAvailableRooms(int $lembagaId, array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = "available_rooms_{$lembagaId}_" . md5(serialize($filters));
        
        return Cache::remember($cacheKey, 1800, function () use ($lembagaId, $filters) {
            $query = Ruangan::where('lembaga_id', $lembagaId)
                ->where('status', 'aktif');

            // Apply filters for availability
            if (!empty($filters['day']) && !empty($filters['jam_mulai']) && !empty($filters['jam_selesai'])) {
                $query->whereDoesntHave('jadwal', function ($q) use ($filters) {
                    $q->where('hari', $filters['day'])
                      ->where('jam_mulai', '<', $filters['jam_selesai'])
                      ->where('jam_selesai', '>', $filters['jam_mulai']);
                });
            }

            if (!empty($filters['capacity'])) {
                $query->where('kapasitas', '>=', $filters['capacity']);
            }

            return $query->get();
        });
    }

    /**
     * Clear scheduling-related caches
     */
    public function clearCache(int $lembagaId): void
    {
        $keys = [
            "scheduling_stats_{$lembagaId}",
            "scheduling_activities_{$lembagaId}",
            "scheduling_quality_{$lembagaId}",
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        // Clear pattern-based caches
        Cache::tags(['scheduling', "lembaga_{$lembagaId}"])->flush();

        Log::info('Scheduling cache cleared', ['lembaga_id' => $lembagaId]);
    }

    // Private helper methods

    private function getActiveTeachersCount(int $lembagaId): int
    {
        return Guru::where('lembaga_id', $lembagaId)->where('status', true)->count();
    }

    private function getActiveClassesCount(int $lembagaId): int
    {
        return Kelas::where('lembaga_id', $lembagaId)->where('status', true)->count();
    }

    private function getSubjectsCount(int $lembagaId): int
    {
        return MataPelajaran::whereHas('jenjang.lembaga', function($query) use ($lembagaId) {
            $query->where('id', $lembagaId);
        })->count();
    }

    private function getActiveRoomsCount(int $lembagaId): int
    {
        return DB::table('ruangan')
            ->where('lembaga_id', $lembagaId)
            ->where('status', 'aktif')
            ->count();
    }

    private function getCurrentSchedulesCount(int $lembagaId): int
    {
        return Jadwal::where('lembaga_id', $lembagaId)
            ->where('tahun_ajaran', date('Y'))
            ->count();
    }

    private function getConflictsCount(int $lembagaId): int
    {
        // Find overlapping schedules
        return DB::table('jadwal as j1')
            ->join('jadwal as j2', function($join) {
                $join->on('j1.lembaga_id', '=', 'j2.lembaga_id')
                     ->on('j1.hari', '=', 'j2.hari')
                     ->where('j1.id', '!=', DB::raw('j2.id'));
            })
            ->where('j1.lembaga_id', $lembagaId)
            ->where(function($query) {
                $query->where(function($q) {
                    // Same teacher conflict
                    $q->whereColumn('j1.guru_id', 'j2.guru_id')
                      ->whereRaw('j1.jam_mulai < j2.jam_selesai')
                      ->whereRaw('j1.jam_selesai > j2.jam_mulai');
                })->orWhere(function($q) {
                    // Same room conflict
                    $q->whereColumn('j1.ruangan_id', 'j2.ruangan_id')
                      ->whereRaw('j1.jam_mulai < j2.jam_selesai')
                      ->whereRaw('j1.jam_selesai > j2.jam_mulai');
                });
            })
            ->count();
    }

    private function getSchedulingCompletionRate(int $lembagaId): float
    {
        $totalClasses = $this->getActiveClassesCount($lembagaId);
        $totalSubjects = $this->getSubjectsCount($lembagaId);
        $expectedSchedules = $totalClasses * $totalSubjects;
        $actualSchedules = $this->getCurrentSchedulesCount($lembagaId);

        return $expectedSchedules > 0 ? round(($actualSchedules / $expectedSchedules) * 100, 2) : 0;
    }

    private function getTeacherWorkloadBalance(int $lembagaId): array
    {
        $workloads = DB::table('jadwal')
            ->select('guru_id', DB::raw('COUNT(*) as schedule_count'))
            ->where('lembaga_id', $lembagaId)
            ->groupBy('guru_id')
            ->get();

        if ($workloads->isEmpty()) {
            return ['min' => 0, 'max' => 0, 'avg' => 0, 'balance_score' => 100];
        }

        $counts = $workloads->pluck('schedule_count');
        $min = $counts->min();
        $max = $counts->max();
        $avg = $counts->avg();
        
        // Balance score: 100 means perfect balance, lower means more imbalanced
        $balanceScore = $max > 0 ? round((1 - (($max - $min) / $max)) * 100, 2) : 100;

        return [
            'min' => $min,
            'max' => $max,
            'avg' => round($avg, 2),
            'balance_score' => $balanceScore
        ];
    }

    private function getRoomUtilization(int $lembagaId): float
    {
        $totalSlots = $this->getActiveRoomsCount($lembagaId) * 5 * 8; // 5 days, 8 hours per day
        $usedSlots = $this->getCurrentSchedulesCount($lembagaId);

        return $totalSlots > 0 ? round(($usedSlots / $totalSlots) * 100, 2) : 0;
    }

    private function getScheduleDensity(int $lembagaId): array
    {
        return DB::table('jadwal')
            ->select('hari', DB::raw('COUNT(*) as count'))
            ->where('lembaga_id', $lembagaId)
            ->groupBy('hari')
            ->orderBy('hari')
            ->get()
            ->toArray();
    }

    private function getPeakHours(int $lembagaId): array
    {
        return DB::table('jadwal')
            ->select(DB::raw('HOUR(jam_mulai) as hour'), DB::raw('COUNT(*) as count'))
            ->where('lembaga_id', $lembagaId)
            ->groupBy(DB::raw('HOUR(jam_mulai)'))
            ->orderBy('count', 'desc')
            ->limit(3)
            ->get()
            ->toArray();
    }
}
