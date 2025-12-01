<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Ruangan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class SmartSchedulingService
{
    protected $constraints = [];
    protected $preferences = [];
    protected $optimization_weights = [
        'teacher_workload_balance' => 0.3,
        'room_utilization' => 0.2,
        'time_preference' => 0.2,
        'conflict_avoidance' => 0.3
    ];
    
    /**
     * Generate optimal schedule using AI algorithms
     */
    public function generateOptimalSchedule($lembaga_id, $options = [])
    {
        $start_time = microtime(true);
        
        // Set default options
        $options = array_merge([
            'semester' => 'Ganjil',
            'tahun_ajaran' => date('Y'),
            'days_per_week' => 6, // Monday to Saturday
            'periods_per_day' => 8,
            'algorithm' => 'genetic', // genetic, simulated_annealing, constraint_satisfaction
            'max_iterations' => 1000,
            'optimization_level' => 'high' // low, medium, high
        ], $options);
        
        // Initialize constraints and data
        $this->initializeConstraints($lembaga_id);
        $schedule_data = $this->prepareScheduleData($lembaga_id, $options);
        
        // Apply AI scheduling algorithm
        $optimal_schedule = $this->applySchedulingAlgorithm($schedule_data, $options);
        
        // Validate and optimize schedule
        $validated_schedule = $this->validateAndOptimize($optimal_schedule, $schedule_data);
        
        // Calculate quality metrics
        $quality_metrics = $this->calculateScheduleQuality($validated_schedule, $schedule_data);
        
        $execution_time = round(microtime(true) - $start_time, 3);
        
        return [
            'schedule' => $validated_schedule,
            'quality_metrics' => $quality_metrics,
            'generation_info' => [
                'algorithm_used' => $options['algorithm'],
                'execution_time' => $execution_time,
                'iterations_performed' => $quality_metrics['iterations'] ?? 0,
                'optimization_level' => $options['optimization_level'],
                'generated_at' => Carbon::now()
            ],
            'recommendations' => $this->generateScheduleRecommendations($validated_schedule, $quality_metrics)
        ];
    }
    
    /**
     * Initialize scheduling constraints
     */
    private function initializeConstraints($lembaga_id)
    {
        $this->constraints = [
            // Hard constraints (must be satisfied)
            'no_teacher_double_booking' => true,
            'no_room_double_booking' => true,
            'no_class_double_booking' => true,
            'respect_teacher_availability' => true,
            'respect_room_capacity' => true,
            
            // Soft constraints (preferences)
            'teacher_preferred_times' => true,
            'balanced_workload' => true,
            'subject_time_preferences' => true,
            'minimize_teacher_travel' => true,
            'avoid_single_period_gaps' => true
        ];
        
        $this->preferences = [
            'morning_subjects' => ['Matematika', 'Bahasa Indonesia', 'IPA'],
            'afternoon_subjects' => ['Olahraga', 'Seni', 'Keterampilan'],
            'max_consecutive_periods' => 3,
            'preferred_break_periods' => [4, 7], // After 4th and 7th period
            'teacher_max_periods_per_day' => 6
        ];
    }
    
    /**
     * Prepare data for scheduling algorithm
     */
    private function prepareScheduleData($lembaga_id, $options)
    {
        // Get teachers with their subjects and availability
        $teachers = Guru::where('lembaga_id', $lembaga_id)
            ->where('status', true)
            ->with(['mataPelajaran'])
            ->get();
            
        // Get classes that need scheduling
        $classes = Kelas::where('lembaga_id', $lembaga_id)
            ->where('status', true)
            ->with(['jenjang'])
            ->get();
            
        // Get available rooms
        $rooms = DB::table('ruangan')
            ->where('lembaga_id', $lembaga_id)
            ->where('status', 'aktif')
            ->get();
            
        // Get subjects with their hour requirements
        $subjects = MataPelajaran::whereHas('jenjang.lembaga', function($query) use ($lembaga_id) {
            $query->where('id', $lembaga_id);
        })->with(['jenjang'])->get();
        
        // Calculate teaching requirements
        $teaching_requirements = $this->calculateTeachingRequirements($classes, $subjects);
        
        // Analyze teacher workload and availability
        $teacher_analysis = $this->analyzeTeacherWorkload($teachers, $teaching_requirements);
        
        return [
            'teachers' => $teachers,
            'classes' => $classes,
            'rooms' => $rooms,
            'subjects' => $subjects,
            'teaching_requirements' => $teaching_requirements,
            'teacher_analysis' => $teacher_analysis,
            'time_slots' => $this->generateTimeSlots($options),
            'constraints' => $this->constraints,
            'preferences' => $this->preferences
        ];
    }
    
    /**
     * Apply AI scheduling algorithm
     */
    private function applySchedulingAlgorithm($data, $options)
    {
        switch ($options['algorithm']) {
            case 'genetic':
                return $this->geneticAlgorithmScheduling($data, $options);
            case 'simulated_annealing':
                return $this->geneticAlgorithmScheduling($data, $options); // Fallback to genetic for now
            case 'constraint_satisfaction':
                return $this->geneticAlgorithmScheduling($data, $options); // Fallback to genetic for now
            default:
                return $this->geneticAlgorithmScheduling($data, $options);
        }
    }
    
    /**
     * Genetic Algorithm for schedule optimization
     */
    private function geneticAlgorithmScheduling($data, $options)
    {
        $population_size = $options['optimization_level'] === 'high' ? 100 : 50;
        $generations = min($options['max_iterations'], 500);
        
        // Initialize population
        $population = [];
        for ($i = 0; $i < $population_size; $i++) {
            $population[] = $this->generateRandomSchedule($data);
        }
        
        $best_schedule = null;
        $best_fitness = -1;
        $iterations = 0;
        
        for ($generation = 0; $generation < $generations; $generation++) {
            // Evaluate fitness for each individual
            $fitness_scores = [];
            foreach ($population as $index => $individual) {
                $fitness = $this->calculateFitness($individual, $data);
                $fitness_scores[$index] = $fitness;
                
                if ($fitness > $best_fitness) {
                    $best_fitness = $fitness;
                    $best_schedule = $individual;
                }
            }
            
            // Selection, crossover, and mutation
            $new_population = [];
            
            // Keep best individuals (elitism)
            $elite_count = intval($population_size * 0.1);
            arsort($fitness_scores);
            $elite_indices = array_keys(array_slice($fitness_scores, 0, $elite_count, true));
            foreach ($elite_indices as $index) {
                $new_population[] = $population[$index];
            }
            
            // Generate new individuals through crossover and mutation
            while (count($new_population) < $population_size) {
                $parent1 = $this->tournamentSelection($population, $fitness_scores);
                $parent2 = $this->tournamentSelection($population, $fitness_scores);
                
                $offspring = $this->crossover($parent1, $parent2, $data);
                $offspring = $this->mutate($offspring, $data);
                
                $new_population[] = $offspring;
            }
            
            $population = $new_population;
            $iterations++;
            
            // Early termination if fitness is good enough
            if ($best_fitness > 0.95) {
                break;
            }
        }
        
        return [
            'schedule' => $best_schedule,
            'fitness' => $best_fitness,
            'iterations' => $iterations
        ];
    }
    
    /**
     * Generate random initial schedule
     */
    private function generateRandomSchedule($data)
    {
        $schedule = [];
        $assignments = [];
        
        // Create assignment slots
        foreach ($data['time_slots'] as $day => $periods) {
            foreach ($periods as $period) {
                foreach ($data['classes'] as $class) {
                    $slot_id = "{$day}_{$period}_{$class->id}";
                    $assignments[$slot_id] = [
                        'day' => $day,
                        'period' => $period,
                        'kelas_id' => $class->id,
                        'guru_id' => null,
                        'mata_pelajaran_id' => null,
                        'ruangan_id' => null
                    ];
                }
            }
        }
        
        // Randomly assign subjects to slots
        foreach ($data['teaching_requirements'] as $requirement) {
            $available_slots = array_filter($assignments, function($slot) use ($requirement) {
                return $slot['kelas_id'] == $requirement['kelas_id'] && 
                       $slot['guru_id'] === null;
            });
            
            if (!empty($available_slots)) {
                $random_slots = array_rand($available_slots, min(count($available_slots), $requirement['hours_per_week']));
                if (!is_array($random_slots)) $random_slots = [$random_slots];
                
                foreach ($random_slots as $slot_key) {
                    $assignments[$slot_key]['guru_id'] = $requirement['guru_id'];
                    $assignments[$slot_key]['mata_pelajaran_id'] = $requirement['mata_pelajaran_id'];
                    $assignments[$slot_key]['ruangan_id'] = $data['rooms'][array_rand($data['rooms'])]->id ?? null;
                }
            }
        }
        
        return array_values($assignments);
    }
    
    /**
     * Calculate fitness score for a schedule
     */
    private function calculateFitness($schedule, $data)
    {
        $fitness = 1.0;
        $penalties = [];
        
        // Hard constraint violations
        $hard_violations = $this->checkHardConstraints($schedule, $data);
        foreach ($hard_violations as $violation) {
            $fitness *= 0.5; // Heavy penalty for hard constraint violations
            $penalties[] = $violation;
        }
        
        // Soft constraint violations
        $soft_violations = $this->checkSoftConstraints($schedule, $data);
        foreach ($soft_violations as $violation => $penalty) {
            $fitness *= (1.0 - $penalty * 0.1); // Lighter penalties for soft constraints
        }
        
        // Optimization bonuses
        $optimization_bonus = $this->calculateOptimizationBonus($schedule, $data);
        $fitness *= (1.0 + $optimization_bonus * 0.1);
        
        return max(0, $fitness);
    }
    
    /**
     * Check hard constraints
     */
    private function checkHardConstraints($schedule, $data)
    {
        $violations = [];
        
        // Group by time slots
        $time_slots = [];
        foreach ($schedule as $assignment) {
            if ($assignment['guru_id']) {
                $slot_key = $assignment['day'] . '_' . $assignment['period'];
                $time_slots[$slot_key][] = $assignment;
            }
        }
        
        foreach ($time_slots as $slot_key => $assignments) {
            // Check teacher double booking
            $teachers = array_column($assignments, 'guru_id');
            if (count($teachers) !== count(array_unique($teachers))) {
                $violations[] = "Teacher double booking at {$slot_key}";
            }
            
            // Check room double booking
            $rooms = array_filter(array_column($assignments, 'ruangan_id'));
            if (count($rooms) !== count(array_unique($rooms))) {
                $violations[] = "Room double booking at {$slot_key}";
            }
        }
        
        return $violations;
    }
    
    /**
     * Check soft constraints
     */
    private function checkSoftConstraints($schedule, $data)
    {
        $violations = [];
        
        // Analyze teacher workload balance
        $teacher_workload = [];
        foreach ($schedule as $assignment) {
            if ($assignment['guru_id']) {
                $teacher_workload[$assignment['guru_id']] = ($teacher_workload[$assignment['guru_id']] ?? 0) + 1;
            }
        }
        
        $workload_variance = $this->calculateVariance(array_values($teacher_workload));
        if ($workload_variance > 2) {
            $violations['workload_imbalance'] = min(1.0, $workload_variance / 10);
        }
        
        // Check for single period gaps
        $class_schedules = [];
        foreach ($schedule as $assignment) {
            if ($assignment['guru_id']) {
                $class_schedules[$assignment['kelas_id']][$assignment['day']][] = $assignment['period'];
            }
        }
        
        $gap_penalty = 0;
        foreach ($class_schedules as $kelas_id => $days) {
            foreach ($days as $day => $periods) {
                sort($periods);
                for ($i = 1; $i < count($periods); $i++) {
                    if ($periods[$i] - $periods[$i-1] == 2) { // Single period gap
                        $gap_penalty += 0.1;
                    }
                }
            }
        }
        
        if ($gap_penalty > 0) {
            $violations['single_period_gaps'] = min(1.0, $gap_penalty);
        }
        
        return $violations;
    }
    
    /**
     * Calculate optimization bonus
     */
    private function calculateOptimizationBonus($schedule, $data)
    {
        $bonus = 0;
        
        // Subject time preference bonus
        foreach ($schedule as $assignment) {
            if ($assignment['mata_pelajaran_id'] && $assignment['period']) {
                $subject = collect($data['subjects'])->firstWhere('id', $assignment['mata_pelajaran_id']);
                if ($subject) {
                    // Morning subjects in morning periods (1-4)
                    if (in_array($subject->nama, $this->preferences['morning_subjects']) && $assignment['period'] <= 4) {
                        $bonus += 0.1;
                    }
                    // Afternoon subjects in afternoon periods (5-8)
                    if (in_array($subject->nama, $this->preferences['afternoon_subjects']) && $assignment['period'] >= 5) {
                        $bonus += 0.1;
                    }
                }
            }
        }
        
        return $bonus;
    }
    
    /**
     * Tournament selection for genetic algorithm
     */
    private function tournamentSelection($population, $fitness_scores, $tournament_size = 3)
    {
        $tournament = array_rand($fitness_scores, min($tournament_size, count($fitness_scores)));
        if (!is_array($tournament)) $tournament = [$tournament];
        
        $best_index = $tournament[0];
        $best_fitness = $fitness_scores[$best_index];
        
        foreach ($tournament as $index) {
            if ($fitness_scores[$index] > $best_fitness) {
                $best_fitness = $fitness_scores[$index];
                $best_index = $index;
            }
        }
        
        return $population[$best_index];
    }
    
    /**
     * Crossover operation for genetic algorithm
     */
    private function crossover($parent1, $parent2, $data)
    {
        $offspring = $parent1;
        $crossover_rate = 0.6;
        
        for ($i = 0; $i < count($offspring); $i++) {
            if (rand() / getrandmax() < $crossover_rate) {
                $offspring[$i] = $parent2[$i];
            }
        }
        
        return $offspring;
    }
    
    /**
     * Mutation operation for genetic algorithm
     */
    private function mutate($individual, $data, $mutation_rate = 0.1)
    {
        for ($i = 0; $i < count($individual); $i++) {
            if (rand() / getrandmax() < $mutation_rate) {
                // Randomly change assignment
                if ($individual[$i]['guru_id']) {
                    // Sometimes clear the assignment
                    if (rand() / getrandmax() < 0.3) {
                        $individual[$i]['guru_id'] = null;
                        $individual[$i]['mata_pelajaran_id'] = null;
                        $individual[$i]['ruangan_id'] = null;
                    } else {
                        // Or change room
                        $individual[$i]['ruangan_id'] = $data['rooms'][array_rand($data['rooms'])]->id ?? null;
                    }
                }
            }
        }
        
        return $individual;
    }
    
    /**
     * Calculate teaching requirements for classes
     */
    private function calculateTeachingRequirements($classes, $subjects)
    {
        $requirements = [];
        
        foreach ($classes as $class) {
            foreach ($subjects as $subject) {
                // Check if subject is applicable to this class level
                if ($this->isSubjectApplicableToClass($subject, $class)) {
                    $requirements[] = [
                        'kelas_id' => $class->id,
                        'mata_pelajaran_id' => $subject->id,
                        'guru_id' => null, // To be assigned
                        'hours_per_week' => $this->getSubjectHoursPerWeek($subject, $class),
                        'subject_category' => $subject->kategori
                    ];
                }
            }
        }
        
        return $requirements;
    }
    
    /**
     * Check if subject is applicable to class
     */
    private function isSubjectApplicableToClass($subject, $class)
    {
        // Check jenjang compatibility
        if ($subject->jenjang && $class->jenjang) {
            return $subject->jenjang->id === $class->jenjang->id;
        }
        
        return true; // Default to applicable if no specific jenjang rules
    }
    
    /**
     * Get subject hours per week for a class
     */
    private function getSubjectHoursPerWeek($subject, $class)
    {
        // Default hours based on subject category
        $default_hours = [
            'Wajib' => 4,
            'Muatan Lokal' => 2,
            'Pengembangan Diri' => 2,
            'Kejuruan' => 6
        ];
        
        return $default_hours[$subject->kategori] ?? 3;
    }
    
    /**
     * Analyze teacher workload
     */
    private function analyzeTeacherWorkload($teachers, $requirements)
    {
        $analysis = [];
        
        foreach ($teachers as $teacher) {
            $subjects = $teacher->mataPelajaran->pluck('id')->toArray();
            $applicable_requirements = array_filter($requirements, function($req) use ($subjects) {
                return in_array($req['mata_pelajaran_id'], $subjects);
            });
            
            $total_hours = array_sum(array_column($applicable_requirements, 'hours_per_week'));
            
            $analysis[$teacher->id] = [
                'teacher' => $teacher,
                'subjects' => $subjects,
                'total_required_hours' => $total_hours,
                'max_capacity' => 30, // Default max hours per week
                'utilization_rate' => min(100, ($total_hours / 30) * 100),
                'availability_score' => max(0, 100 - (($total_hours / 30) * 100))
            ];
        }
        
        return $analysis;
    }
    
    /**
     * Generate time slots
     */
    private function generateTimeSlots($options)
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        if ($options['days_per_week'] >= 6) {
            $days[] = 'Sabtu';
        }
        
        $time_slots = [];
        foreach ($days as $day) {
            for ($period = 1; $period <= $options['periods_per_day']; $period++) {
                $time_slots[$day][] = $period;
            }
        }
        
        return $time_slots;
    }
    
    /**
     * Validate and optimize final schedule
     */
    private function validateAndOptimize($schedule_result, $data)
    {
        $schedule = $schedule_result['schedule'] ?? $schedule_result;
        
        // Remove null assignments
        $validated_schedule = array_filter($schedule, function($assignment) {
            return $assignment['guru_id'] !== null;
        });
        
        // Assign remaining requirements
        $validated_schedule = $this->assignRemainingRequirements($validated_schedule, $data);
        
        return array_values($validated_schedule);
    }
    
    /**
     * Assign remaining teaching requirements
     */
    private function assignRemainingRequirements($schedule, $data)
    {
        // Count assigned hours per requirement
        $assigned_hours = [];
        foreach ($schedule as $assignment) {
            $key = $assignment['kelas_id'] . '_' . $assignment['mata_pelajaran_id'];
            $assigned_hours[$key] = ($assigned_hours[$key] ?? 0) + 1;
        }
        
        // Find unassigned requirements
        foreach ($data['teaching_requirements'] as $requirement) {
            $key = $requirement['kelas_id'] . '_' . $requirement['mata_pelajaran_id'];
            $assigned = $assigned_hours[$key] ?? 0;
            $needed = $requirement['hours_per_week'] - $assigned;
            
            if ($needed > 0) {
                // Find available slots for this class
                $available_slots = $this->findAvailableSlots($schedule, $requirement['kelas_id'], $data);
                
                // Assign to available slots
                $slots_to_assign = array_slice($available_slots, 0, $needed);
                foreach ($slots_to_assign as $slot) {
                    $schedule[] = [
                        'day' => $slot['day'],
                        'period' => $slot['period'],
                        'kelas_id' => $requirement['kelas_id'],
                        'guru_id' => $this->findBestTeacher($requirement['mata_pelajaran_id'], $data),
                        'mata_pelajaran_id' => $requirement['mata_pelajaran_id'],
                        'ruangan_id' => $this->findBestRoom($requirement, $data)
                    ];
                }
            }
        }
        
        return $schedule;
    }
    
    /**
     * Find available time slots for a class
     */
    private function findAvailableSlots($schedule, $kelas_id, $data)
    {
        $occupied_slots = [];
        foreach ($schedule as $assignment) {
            if ($assignment['kelas_id'] == $kelas_id) {
                $occupied_slots[] = $assignment['day'] . '_' . $assignment['period'];
            }
        }
        
        $available_slots = [];
        foreach ($data['time_slots'] as $day => $periods) {
            foreach ($periods as $period) {
                $slot_key = $day . '_' . $period;
                if (!in_array($slot_key, $occupied_slots)) {
                    $available_slots[] = ['day' => $day, 'period' => $period];
                }
            }
        }
        
        return $available_slots;
    }
    
    /**
     * Find best teacher for a subject
     */
    private function findBestTeacher($mata_pelajaran_id, $data)
    {
        foreach ($data['teachers'] as $teacher) {
            if ($teacher->mataPelajaran->contains('id', $mata_pelajaran_id)) {
                return $teacher->id;
            }
        }
        
        return null;
    }
    
    /**
     * Find best room for a requirement
     */
    private function findBestRoom($requirement, $data)
    {
        // Simple room assignment - can be enhanced with capacity and type matching
        return $data['rooms'][array_rand($data['rooms'])]->id ?? null;
    }
    
    /**
     * Calculate schedule quality metrics
     */
    private function calculateScheduleQuality($schedule, $data)
    {
        $metrics = [
            'total_assignments' => count($schedule),
            'completion_rate' => 0,
            'teacher_utilization' => [],
            'room_utilization' => [],
            'conflict_count' => 0,
            'optimization_score' => 0,
            'fitness_score' => $this->calculateFitness($schedule, $data)
        ];
        
        // Calculate completion rate
        $total_required_hours = array_sum(array_column($data['teaching_requirements'], 'hours_per_week'));
        $metrics['completion_rate'] = $total_required_hours > 0 ? 
            (count($schedule) / $total_required_hours) * 100 : 0;
        
        // Calculate teacher utilization
        $teacher_hours = [];
        foreach ($schedule as $assignment) {
            $teacher_hours[$assignment['guru_id']] = ($teacher_hours[$assignment['guru_id']] ?? 0) + 1;
        }
        
        foreach ($data['teachers'] as $teacher) {
            $hours = $teacher_hours[$teacher->id] ?? 0;
            $metrics['teacher_utilization'][$teacher->id] = [
                'name' => $teacher->nama,
                'assigned_hours' => $hours,
                'utilization_rate' => min(100, ($hours / 30) * 100)
            ];
        }
        
        // Count conflicts
        $metrics['conflict_count'] = count($this->checkHardConstraints($schedule, $data));
        
        // Calculate optimization score
        $metrics['optimization_score'] = round($metrics['fitness_score'] * 100, 1);
        
        return $metrics;
    }
    
    /**
     * Generate schedule recommendations
     */
    private function generateScheduleRecommendations($schedule, $metrics)
    {
        $recommendations = [];
        
        // Completion rate recommendations
        if ($metrics['completion_rate'] < 90) {
            $recommendations[] = [
                'type' => 'completion',
                'priority' => 'high',
                'message' => 'Tingkatkan tingkat penyelesaian jadwal dengan menambah slot waktu atau mengoptimalkan distribusi guru'
            ];
        }
        
        // Conflict recommendations
        if ($metrics['conflict_count'] > 0) {
            $recommendations[] = [
                'type' => 'conflict',
                'priority' => 'critical',
                'message' => "Terdapat {$metrics['conflict_count']} konflik jadwal yang perlu diselesaikan"
            ];
        }
        
        // Teacher utilization recommendations
        $underutilized_teachers = array_filter($metrics['teacher_utilization'], function($util) {
            return $util['utilization_rate'] < 50;
        });
        
        if (!empty($underutilized_teachers)) {
            $recommendations[] = [
                'type' => 'utilization',
                'priority' => 'medium',
                'message' => 'Beberapa guru memiliki beban kerja rendah - pertimbangkan redistribusi mata pelajaran'
            ];
        }
        
        // Optimization recommendations
        if ($metrics['optimization_score'] < 70) {
            $recommendations[] = [
                'type' => 'optimization',
                'priority' => 'medium',
                'message' => 'Jadwal dapat dioptimalkan lebih lanjut dengan menyesuaikan preferensi waktu mata pelajaran'
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Calculate variance
     */
    private function calculateVariance($values)
    {
        if (empty($values)) return 0;
        
        $mean = array_sum($values) / count($values);
        $variance = array_sum(array_map(function($x) use ($mean) {
            return pow($x - $mean, 2);
        }, $values)) / count($values);
        
        return sqrt($variance);
    }
    
    /**
     * Export schedule to different formats
     */
    public function exportSchedule($schedule, $format = 'array')
    {
        switch ($format) {
            case 'grid':
                return $this->formatScheduleGrid($schedule);
            case 'teacher':
                return $this->formatScheduleByTeacher($schedule);
            case 'class':
                return $this->formatScheduleByClass($schedule);
            default:
                return $schedule;
        }
    }
    
    /**
     * Format schedule as grid (day x period)
     */
    private function formatScheduleGrid($schedule)
    {
        $grid = [];
        
        foreach ($schedule as $assignment) {
            $day = $assignment['day'];
            $period = $assignment['period'];
            
            if (!isset($grid[$day])) {
                $grid[$day] = [];
            }
            
            $grid[$day][$period] = $assignment;
        }
        
        return $grid;
    }
    
    /**
     * Format schedule by teacher
     */
    private function formatScheduleByTeacher($schedule)
    {
        $teacher_schedules = [];
        
        foreach ($schedule as $assignment) {
            $teacher_id = $assignment['guru_id'];
            if (!isset($teacher_schedules[$teacher_id])) {
                $teacher_schedules[$teacher_id] = [];
            }
            
            $teacher_schedules[$teacher_id][] = $assignment;
        }
        
        return $teacher_schedules;
    }
    
    /**
     * Format schedule by class
     */
    private function formatScheduleByClass($schedule)
    {
        $class_schedules = [];
        
        foreach ($schedule as $assignment) {
            $kelas_id = $assignment['kelas_id'];
            if (!isset($class_schedules[$kelas_id])) {
                $class_schedules[$kelas_id] = [];
            }
            
            $class_schedules[$kelas_id][] = $assignment;
        }
        
        return $class_schedules;
    }
}
