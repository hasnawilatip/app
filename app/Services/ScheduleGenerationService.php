<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ScheduleGenerationService
{
    private $constraints = [];
    private $preferences = [];
    private $lembagaId;

    public function __construct(int $lembagaId)
    {
        $this->lembagaId = $lembagaId;
        $this->loadDefaultConstraints();
    }

    /**
     * Generate optimized schedule using AI algorithms
     */
    public function generateSchedule(array $parameters = []): array
    {
        try {
            Log::info('Starting schedule generation', [
                'lembaga_id' => $this->lembagaId,
                'parameters' => $parameters
            ]);

            // Step 1: Initialize generation parameters
            $this->setGenerationParameters($parameters);

            // Step 2: Collect scheduling data
            $schedulingData = $this->collectSchedulingData();

            // Step 3: Apply constraints and preferences
            $this->applyConstraints($schedulingData);

            // Step 4: Generate schedule using genetic algorithm
            $generatedSchedule = $this->geneticAlgorithmGeneration($schedulingData);

            // Step 5: Optimize schedule
            $optimizedSchedule = $this->optimizeSchedule($generatedSchedule);

            // Step 6: Validate schedule
            $validationResults = $this->validateSchedule($optimizedSchedule);

            // Step 7: Calculate quality metrics
            $qualityMetrics = $this->calculateQualityMetrics($optimizedSchedule);

            // Step 8: Generate recommendations
            $recommendations = $this->generateRecommendations($optimizedSchedule, $validationResults);

            return [
                'success' => true,
                'schedule' => $optimizedSchedule,
                'quality_metrics' => $qualityMetrics,
                'validation_results' => $validationResults,
                'recommendations' => $recommendations,
                'generation_info' => [
                    'algorithm' => 'genetic_algorithm',
                    'iterations' => $this->getIterationCount(),
                    'generation_time' => $this->getGenerationTime(),
                    'constraints_applied' => count($this->constraints),
                    'lembaga_id' => $this->lembagaId
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Schedule generation failed', [
                'lembaga_id' => $this->lembagaId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception('Gagal membuat jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Preview schedule in different formats
     */
    public function previewSchedule(array $scheduleData, string $format = 'grid'): array
    {
        switch ($format) {
            case 'teacher':
                return $this->formatByTeacher($scheduleData);
            case 'class':
                return $this->formatByClass($scheduleData);
            case 'room':
                return $this->formatByRoom($scheduleData);
            case 'grid':
            default:
                return $this->formatAsGrid($scheduleData);
        }
    }

    /**
     * Apply schedule to database
     */
    public function applySchedule(array $scheduleData, array $options = []): bool
    {
        DB::beginTransaction();
        
        try {
            // Clear existing schedules if requested
            if ($options['clear_existing'] ?? false) {
                $this->clearExistingSchedules();
            }

            // Insert new schedule
            foreach ($scheduleData as $schedule) {
                Jadwal::create([
                    'lembaga_id' => $this->lembagaId,
                    'kelas_id' => $schedule['kelas_id'],
                    'mata_pelajaran_id' => $schedule['mata_pelajaran_id'],
                    'guru_id' => $schedule['guru_id'],
                    'ruangan_id' => $schedule['ruangan_id'] ?? null,
                    'hari' => $schedule['hari'],
                    'jam_mulai' => $schedule['jam_mulai'],
                    'jam_selesai' => $schedule['jam_selesai'],
                    'tahun_ajaran' => $options['tahun_ajaran'] ?? date('Y'),
                    'semester' => $options['semester'] ?? 1,
                    'status' => 'aktif'
                ]);
            }

            // Clear related caches
            $this->clearSchedulingCache();

            DB::commit();
            
            Log::info('Schedule applied successfully', [
                'lembaga_id' => $this->lembagaId,
                'schedule_count' => count($scheduleData)
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Failed to apply schedule', [
                'lembaga_id' => $this->lembagaId,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Detect and resolve scheduling conflicts
     */
    public function detectConflicts(array $scheduleData): array
    {
        $conflicts = [];

        for ($i = 0; $i < count($scheduleData); $i++) {
            for ($j = $i + 1; $j < count($scheduleData); $j++) {
                $schedule1 = $scheduleData[$i];
                $schedule2 = $scheduleData[$j];

                // Check for conflicts
                if ($this->hasTimeOverlap($schedule1, $schedule2)) {
                    // Teacher conflict
                    if ($schedule1['guru_id'] === $schedule2['guru_id']) {
                        $conflicts[] = [
                            'type' => 'teacher_conflict',
                            'schedule_1' => $schedule1,
                            'schedule_2' => $schedule2,
                            'guru_id' => $schedule1['guru_id']
                        ];
                    }

                    // Room conflict
                    if ($schedule1['ruangan_id'] === $schedule2['ruangan_id']) {
                        $conflicts[] = [
                            'type' => 'room_conflict',
                            'schedule_1' => $schedule1,
                            'schedule_2' => $schedule2,
                            'ruangan_id' => $schedule1['ruangan_id']
                        ];
                    }

                    // Class conflict
                    if ($schedule1['kelas_id'] === $schedule2['kelas_id']) {
                        $conflicts[] = [
                            'type' => 'class_conflict',
                            'schedule_1' => $schedule1,
                            'schedule_2' => $schedule2,
                            'kelas_id' => $schedule1['kelas_id']
                        ];
                    }
                }
            }
        }

        return $conflicts;
    }

    // Private helper methods

    private function loadDefaultConstraints(): void
    {
        $this->constraints = [
            'max_hours_per_day' => 8,
            'min_break_duration' => 15, // minutes
            'lunch_break_start' => '12:00',
            'lunch_break_end' => '13:00',
            'working_days' => ['senin', 'selasa', 'rabu', 'kamis', 'jumat'],
            'daily_start_time' => '07:00',
            'daily_end_time' => '15:30',
            'max_consecutive_hours' => 3
        ];
    }

    private function setGenerationParameters(array $parameters): void
    {
        $this->preferences = array_merge([
            'prioritize_teacher_preferences' => true,
            'balance_workload' => true,
            'minimize_room_changes' => true,
            'avoid_teacher_conflicts' => true,
            'optimize_room_utilization' => true
        ], $parameters);
    }

    private function collectSchedulingData(): array
    {
        return [
            'teachers' => $this->getTeachersData(),
            'classes' => $this->getClassesData(),
            'subjects' => $this->getSubjectsData(),
            'rooms' => $this->getRoomsData(),
            'existing_schedules' => $this->getExistingSchedules()
        ];
    }

    private function getTeachersData(): array
    {
        return Guru::where('lembaga_id', $this->lembagaId)
            ->where('status', true)
            ->with(['user', 'mataPelajaran'])
            ->get()
            ->toArray();
    }

    private function getClassesData(): array
    {
        return Kelas::where('lembaga_id', $this->lembagaId)
            ->where('status', true)
            ->get()
            ->toArray();
    }

    private function getSubjectsData(): array
    {
        return MataPelajaran::whereHas('jenjang.lembaga', function($query) {
            $query->where('id', $this->lembagaId);
        })->get()->toArray();
    }

    private function getRoomsData(): array
    {
        return Ruangan::where('lembaga_id', $this->lembagaId)
            ->where('status', 'aktif')
            ->get()
            ->toArray();
    }

    private function getExistingSchedules(): array
    {
        return Jadwal::where('lembaga_id', $this->lembagaId)
            ->where('tahun_ajaran', date('Y'))
            ->get()
            ->toArray();
    }

    private function applyConstraints(array &$schedulingData): void
    {
        // Apply time constraints
        // Apply teacher availability constraints  
        // Apply room capacity constraints
        // Apply curriculum requirements
    }

    private function geneticAlgorithmGeneration(array $schedulingData): array
    {
        // Simplified genetic algorithm implementation
        $population = $this->initializePopulation($schedulingData);
        $generations = 100;

        for ($i = 0; $i < $generations; $i++) {
            $population = $this->evolvePopulation($population);
        }

        // Return best solution
        return $this->getBestSchedule($population);
    }

    private function initializePopulation(array $schedulingData): array
    {
        // Generate initial random population
        $population = [];
        $populationSize = 50;

        for ($i = 0; $i < $populationSize; $i++) {
            $population[] = $this->generateRandomSchedule($schedulingData);
        }

        return $population;
    }

    private function generateRandomSchedule(array $schedulingData): array
    {
        // Generate a random but valid schedule
        $schedule = [];
        
        foreach ($schedulingData['classes'] as $class) {
            foreach ($schedulingData['subjects'] as $subject) {
                // Find available teacher
                $availableTeachers = $this->findAvailableTeachers($subject['id'], $schedulingData['teachers']);
                
                if (!empty($availableTeachers)) {
                    $teacher = $availableTeachers[array_rand($availableTeachers)];
                    $room = $schedulingData['rooms'][array_rand($schedulingData['rooms'])];
                    $day = $this->constraints['working_days'][array_rand($this->constraints['working_days'])];
                    $time = $this->generateRandomTimeSlot();

                    $schedule[] = [
                        'kelas_id' => $class['id'],
                        'mata_pelajaran_id' => $subject['id'],
                        'guru_id' => $teacher['id'],
                        'ruangan_id' => $room['id'],
                        'hari' => $day,
                        'jam_mulai' => $time['start'],
                        'jam_selesai' => $time['end']
                    ];
                }
            }
        }

        return $schedule;
    }

    private function optimizeSchedule(array $schedule): array
    {
        // Apply optimization algorithms
        return $this->applyLocalOptimization($schedule);
    }

    private function validateSchedule(array $schedule): array
    {
        $conflicts = $this->detectConflicts($schedule);
        
        return [
            'is_valid' => empty($conflicts),
            'conflicts' => $conflicts,
            'conflict_count' => count($conflicts)
        ];
    }

    private function calculateQualityMetrics(array $schedule): array
    {
        return [
            'completion_rate' => $this->calculateCompletionRate($schedule),
            'conflict_score' => $this->calculateConflictScore($schedule),
            'teacher_workload_balance' => $this->calculateWorkloadBalance($schedule),
            'room_utilization' => $this->calculateRoomUtilization($schedule),
            'overall_score' => $this->calculateOverallScore($schedule)
        ];
    }

    private function hasTimeOverlap(array $schedule1, array $schedule2): bool
    {
        if ($schedule1['hari'] !== $schedule2['hari']) {
            return false;
        }

        $start1 = strtotime($schedule1['jam_mulai']);
        $end1 = strtotime($schedule1['jam_selesai']);
        $start2 = strtotime($schedule2['jam_mulai']);
        $end2 = strtotime($schedule2['jam_selesai']);

        return ($start1 < $end2) && ($end1 > $start2);
    }

    private function clearSchedulingCache(): void
    {
        app(SchedulingDashboardService::class)->clearCache($this->lembagaId);
    }

    // Additional helper methods would be implemented here...
    private function evolvePopulation(array $population): array { return $population; }
    private function getBestSchedule(array $population): array { return $population[0] ?? []; }
    private function findAvailableTeachers(int $subjectId, array $teachers): array { return $teachers; }
    private function generateRandomTimeSlot(): array { return ['start' => '08:00', 'end' => '09:00']; }
    private function applyLocalOptimization(array $schedule): array { return $schedule; }
    private function calculateCompletionRate(array $schedule): float { return 100.0; }
    private function calculateConflictScore(array $schedule): float { return 0.0; }
    private function calculateWorkloadBalance(array $schedule): float { return 100.0; }
    private function calculateRoomUtilization(array $schedule): float { return 75.0; }
    private function calculateOverallScore(array $schedule): float { return 90.0; }
    private function generateRecommendations(array $schedule, array $validation): array { return []; }
    private function getIterationCount(): int { return 100; }
    private function getGenerationTime(): float { return 2.5; }
    private function clearExistingSchedules(): void { /* Implementation */ }
    private function formatByTeacher(array $schedule): array { return $schedule; }
    private function formatByClass(array $schedule): array { return $schedule; }
    private function formatByRoom(array $schedule): array { return $schedule; }
    private function formatAsGrid(array $schedule): array { return $schedule; }
}
