<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AIAcademicRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'guru']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        
        switch ($action) {
            case 'predictPerformance':
                return $this->predictPerformanceRules();
            case 'personalizedLearning':
                return $this->personalizedLearningRules();
            case 'automatedAssessment':
                return $this->automatedAssessmentRules();
            case 'curriculumGapAnalysis':
                return $this->curriculumGapRules();
            case 'intelligentTutoring':
                return $this->intelligentTutoringRules();
            case 'clusterAnalysis':
                return $this->clusterAnalysisRules();
            default:
                return [];
        }
    }

    /**
     * Rules for performance prediction
     */
    protected function predictPerformanceRules(): array
    {
        return [
            'student_id' => 'required|integer|exists:siswas,id',
            'subject_id' => 'sometimes|nullable|integer|exists:mata_pelajarans,id',
            'time_horizon' => 'sometimes|in:1_week,1_month,1_semester,1_year',
            'prediction_type' => 'sometimes|in:grade,performance_trend,risk_assessment,improvement_potential',
            'include_factors' => 'sometimes|array',
            'include_factors.*' => 'in:attendance,homework,participation,previous_grades,learning_style',
            'confidence_threshold' => 'sometimes|numeric|min:0.1|max:1.0'
        ];
    }

    /**
     * Rules for personalized learning
     */
    protected function personalizedLearningRules(): array
    {
        return [
            'student_id' => 'required|integer|exists:siswas,id',
            'preferences' => 'sometimes|array',
            'preferences.learning_style' => 'sometimes|in:visual,auditory,kinesthetic,reading',
            'preferences.difficulty_level' => 'sometimes|in:beginner,intermediate,advanced',
            'preferences.pace' => 'sometimes|in:slow,normal,fast',
            'preferences.interaction_type' => 'sometimes|in:individual,group,mixed',
            'focus_areas' => 'sometimes|array',
            'focus_areas.*' => 'string|max:100',
            'time_available' => 'sometimes|integer|min:15|max:480', // minutes per day
            'current_goals' => 'sometimes|array',
            'exclude_topics' => 'sometimes|array'
        ];
    }

    /**
     * Rules for automated assessment
     */
    protected function automatedAssessmentRules(): array
    {
        return [
            'assessment_type' => 'required|in:essay,multiple_choice,short_answer,project,presentation',
            'submissions' => 'required|array|min:1|max:100',
            'submissions.*.id' => 'required|integer',
            'submissions.*.content' => 'required|string',
            'submissions.*.student_id' => 'required|integer|exists:siswas,id',
            'submissions.*.metadata' => 'sometimes|array',
            'rubric' => 'required|array',
            'rubric.criteria' => 'required|array|min:1',
            'rubric.criteria.*.name' => 'required|string|max:100',
            'rubric.criteria.*.weight' => 'required|numeric|min:0|max:1',
            'rubric.criteria.*.description' => 'sometimes|string|max:500',
            'rubric.total_points' => 'required|integer|min:1|max:1000',
            'assessment_settings' => 'sometimes|array',
            'assessment_settings.check_plagiarism' => 'sometimes|boolean',
            'assessment_settings.language_analysis' => 'sometimes|boolean',
            'assessment_settings.generate_feedback' => 'sometimes|boolean',
            'assessment_settings.auto_grade' => 'sometimes|boolean'
        ];
    }

    /**
     * Rules for curriculum gap analysis
     */
    protected function curriculumGapRules(): array
    {
        return [
            'class_id' => 'sometimes|nullable|integer|exists:kelas,id',
            'subject_id' => 'sometimes|nullable|integer|exists:mata_pelajarans,id',
            'analysis_period' => 'sometimes|array',
            'analysis_period.start' => 'required_with:analysis_period|date',
            'analysis_period.end' => 'required_with:analysis_period|date|after:analysis_period.start',
            'curriculum_standard' => 'sometimes|in:kurikulum_2013,kurikulum_merdeka,cambridge,ib',
            'focus_areas' => 'sometimes|array',
            'focus_areas.*' => 'in:content,skills,assessment,time_allocation,resources',
            'comparison_type' => 'sometimes|in:standard_vs_actual,planned_vs_delivered,expected_vs_achieved',
            'include_recommendations' => 'sometimes|boolean'
        ];
    }

    /**
     * Rules for intelligent tutoring
     */
    protected function intelligentTutoringRules(): array
    {
        return [
            'student_id' => 'required|integer|exists:siswas,id',
            'topic_id' => 'required|integer',
            'session_data' => 'sometimes|array',
            'session_data.current_question' => 'sometimes|integer',
            'session_data.answers_given' => 'sometimes|array',
            'session_data.time_spent' => 'sometimes|integer|min:0',
            'session_data.difficulty_level' => 'sometimes|in:easy,medium,hard',
            'tutoring_mode' => 'sometimes|in:practice,assessment,exploration,review',
            'adaptive_settings' => 'sometimes|array',
            'adaptive_settings.adjust_difficulty' => 'sometimes|boolean',
            'adaptive_settings.provide_hints' => 'sometimes|boolean',
            'adaptive_settings.track_engagement' => 'sometimes|boolean'
        ];
    }

    /**
     * Rules for cluster analysis
     */
    protected function clusterAnalysisRules(): array
    {
        return [
            'class_id' => 'required|integer|exists:kelas,id',
            'criteria' => 'sometimes|array',
            'criteria.performance_weight' => 'sometimes|numeric|min:0|max:1',
            'criteria.engagement_weight' => 'sometimes|numeric|min:0|max:1',
            'criteria.learning_style_weight' => 'sometimes|numeric|min:0|max:1',
            'criteria.improvement_weight' => 'sometimes|numeric|min:0|max:1',
            'cluster_count' => 'sometimes|integer|min:2|max:10',
            'clustering_method' => 'sometimes|in:kmeans,hierarchical,dbscan',
            'analysis_period' => 'sometimes|array',
            'analysis_period.start' => 'required_with:analysis_period|date',
            'analysis_period.end' => 'required_with:analysis_period|date|after:analysis_period.start',
            'include_visualizations' => 'sometimes|boolean',
            'export_format' => 'sometimes|in:json,csv,pdf'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'ID siswa wajib diisi',
            'student_id.exists' => 'Siswa tidak ditemukan',
            'subject_id.exists' => 'Mata pelajaran tidak ditemukan',
            'time_horizon.in' => 'Horizon waktu tidak valid',
            'prediction_type.in' => 'Tipe prediksi tidak valid',
            'confidence_threshold.min' => 'Ambang batas kepercayaan minimal 0.1',
            'confidence_threshold.max' => 'Ambang batas kepercayaan maksimal 1.0',
            'preferences.learning_style.in' => 'Gaya belajar tidak valid',
            'preferences.difficulty_level.in' => 'Tingkat kesulitan tidak valid',
            'preferences.pace.in' => 'Kecepatan belajar tidak valid',
            'time_available.min' => 'Waktu minimal 15 menit',
            'time_available.max' => 'Waktu maksimal 8 jam (480 menit)',
            'assessment_type.required' => 'Tipe assessment wajib dipilih',
            'assessment_type.in' => 'Tipe assessment tidak valid',
            'submissions.required' => 'Submissions wajib diisi',
            'submissions.min' => 'Minimal 1 submission',
            'submissions.max' => 'Maksimal 100 submissions',
            'rubric.required' => 'Rubrik penilaian wajib diisi',
            'rubric.criteria.required' => 'Kriteria penilaian wajib diisi',
            'rubric.criteria.min' => 'Minimal 1 kriteria penilaian',
            'rubric.total_points.min' => 'Total poin minimal 1',
            'rubric.total_points.max' => 'Total poin maksimal 1000',
            'class_id.exists' => 'Kelas tidak ditemukan',
            'analysis_period.start.required_with' => 'Tanggal mulai wajib jika menggunakan periode analisis',
            'analysis_period.end.after' => 'Tanggal selesai harus setelah tanggal mulai',
            'curriculum_standard.in' => 'Standar kurikulum tidak valid',
            'topic_id.required' => 'ID topik wajib diisi',
            'tutoring_mode.in' => 'Mode tutoring tidak valid',
            'cluster_count.min' => 'Jumlah cluster minimal 2',
            'cluster_count.max' => 'Jumlah cluster maksimal 10',
            'clustering_method.in' => 'Metode clustering tidak valid'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $defaults = [
            'time_horizon' => $this->time_horizon ?? '1_semester',
            'prediction_type' => $this->prediction_type ?? 'grade',
            'confidence_threshold' => $this->confidence_threshold ?? 0.7,
            'include_recommendations' => $this->boolean('include_recommendations', true),
            'include_visualizations' => $this->boolean('include_visualizations', true),
            'cluster_count' => $this->cluster_count ?? 5,
            'clustering_method' => $this->clustering_method ?? 'kmeans'
        ];

        // Set assessment settings defaults
        if ($this->has('assessment_settings')) {
            $assessmentDefaults = [
                'check_plagiarism' => $this->boolean('assessment_settings.check_plagiarism', true),
                'language_analysis' => $this->boolean('assessment_settings.language_analysis', true),
                'generate_feedback' => $this->boolean('assessment_settings.generate_feedback', true),
                'auto_grade' => $this->boolean('assessment_settings.auto_grade', true)
            ];
            $defaults['assessment_settings'] = array_merge($this->assessment_settings ?? [], $assessmentDefaults);
        }

        $this->merge($defaults);
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate rubric criteria weights sum to 1.0
            if ($this->has('rubric.criteria')) {
                $this->validateRubricWeights($validator);
            }

            // Validate cluster criteria weights sum to 1.0
            if ($this->has('criteria')) {
                $this->validateClusterWeights($validator);
            }

            // Validate student belongs to user's lembaga
            if ($this->has('student_id')) {
                $this->validateStudentAccess($validator);
            }

            // Validate class belongs to user's lembaga
            if ($this->has('class_id')) {
                $this->validateClassAccess($validator);
            }
        });
    }

    /**
     * Validate rubric weights sum to 1.0
     */
    protected function validateRubricWeights($validator): void
    {
        $criteria = $this->input('rubric.criteria', []);
        $totalWeight = array_sum(array_column($criteria, 'weight'));
        
        if (abs($totalWeight - 1.0) > 0.01) { // Allow small floating point differences
            $validator->errors()->add('rubric.criteria', 
                'Total bobot kriteria harus sama dengan 1.0, saat ini: ' . $totalWeight);
        }
    }

    /**
     * Validate cluster weights sum to 1.0
     */
    protected function validateClusterWeights($validator): void
    {
        $criteria = $this->criteria ?? [];
        $weights = [
            $criteria['performance_weight'] ?? 0,
            $criteria['engagement_weight'] ?? 0,
            $criteria['learning_style_weight'] ?? 0,
            $criteria['improvement_weight'] ?? 0
        ];
        
        $totalWeight = array_sum($weights);
        
        if ($totalWeight > 0 && abs($totalWeight - 1.0) > 0.01) {
            $validator->errors()->add('criteria', 
                'Total bobot kriteria clustering harus sama dengan 1.0, saat ini: ' . $totalWeight);
        }
    }

    /**
     * Validate student access
     */
    protected function validateStudentAccess($validator): void
    {
        $studentExists = \App\Models\Siswa::where('id', $this->student_id)
            ->where('lembaga_id', auth()->user()->lembaga_id)
            ->exists();

        if (!$studentExists) {
            $validator->errors()->add('student_id', 
                'Siswa tidak ditemukan atau tidak dapat diakses');
        }
    }

    /**
     * Validate class access
     */
    protected function validateClassAccess($validator): void
    {
        if ($this->class_id) {
            $classExists = \App\Models\Kelas::where('id', $this->class_id)
                ->where('lembaga_id', auth()->user()->lembaga_id)
                ->exists();

            if (!$classExists) {
                $validator->errors()->add('class_id', 
                    'Kelas tidak ditemukan atau tidak dapat diakses');
            }
        }
    }
}
