<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->lembaga_id;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|numeric|min:2020|max:2030',
            'algorithm' => 'required|in:genetic,simulated_annealing,constraint_satisfaction',
            'optimization_level' => 'required|in:low,medium,high',
            'days_per_week' => 'integer|min:5|max:6',
            'periods_per_day' => 'integer|min:6|max:10',
            'max_consecutive_hours' => 'integer|min:2|max:4',
            'lunch_break_duration' => 'integer|min:30|max:120',
            'prioritize_teacher_preferences' => 'boolean',
            'balance_workload' => 'boolean',
            'minimize_room_changes' => 'boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'semester.required' => 'Semester harus dipilih',
            'semester.in' => 'Semester harus Ganjil atau Genap',
            'tahun_ajaran.required' => 'Tahun ajaran harus diisi',
            'tahun_ajaran.numeric' => 'Tahun ajaran harus berupa angka',
            'tahun_ajaran.min' => 'Tahun ajaran minimal 2020',
            'tahun_ajaran.max' => 'Tahun ajaran maksimal 2030',
            'algorithm.required' => 'Algoritma harus dipilih',
            'algorithm.in' => 'Algoritma tidak valid',
            'optimization_level.required' => 'Level optimasi harus dipilih',
            'optimization_level.in' => 'Level optimasi harus low, medium, atau high',
            'days_per_week.min' => 'Hari per minggu minimal 5',
            'days_per_week.max' => 'Hari per minggu maksimal 6',
            'periods_per_day.min' => 'Jam per hari minimal 6',
            'periods_per_day.max' => 'Jam per hari maksimal 10'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'semester' => 'semester',
            'tahun_ajaran' => 'tahun ajaran',
            'algorithm' => 'algoritma',
            'optimization_level' => 'level optimasi',
            'days_per_week' => 'hari per minggu',
            'periods_per_day' => 'jam per hari'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'days_per_week' => $this->days_per_week ?? 5,
            'periods_per_day' => $this->periods_per_day ?? 8,
            'max_consecutive_hours' => $this->max_consecutive_hours ?? 3,
            'lunch_break_duration' => $this->lunch_break_duration ?? 60,
            'prioritize_teacher_preferences' => $this->boolean('prioritize_teacher_preferences'),
            'balance_workload' => $this->boolean('balance_workload'),
            'minimize_room_changes' => $this->boolean('minimize_room_changes')
        ]);
    }
}
