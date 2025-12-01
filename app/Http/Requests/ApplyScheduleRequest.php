<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplyScheduleRequest extends FormRequest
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
            'clear_existing' => 'boolean',
            'tahun_ajaran' => 'required|numeric|min:2020|max:2030',
            'semester' => 'required|in:1,2',
            'backup_existing' => 'boolean',
            'notify_teachers' => 'boolean',
            'effective_date' => 'date|after_or_equal:today',
            'notes' => 'string|max:500'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'tahun_ajaran.required' => 'Tahun ajaran harus diisi',
            'tahun_ajaran.numeric' => 'Tahun ajaran harus berupa angka',
            'tahun_ajaran.min' => 'Tahun ajaran minimal 2020',
            'tahun_ajaran.max' => 'Tahun ajaran maksimal 2030',
            'semester.required' => 'Semester harus dipilih',
            'semester.in' => 'Semester harus 1 atau 2',
            'effective_date.date' => 'Tanggal efektif harus berupa tanggal yang valid',
            'effective_date.after_or_equal' => 'Tanggal efektif tidak boleh sebelum hari ini',
            'notes.max' => 'Catatan maksimal 500 karakter'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'clear_existing' => $this->boolean('clear_existing'),
            'backup_existing' => $this->boolean('backup_existing'),
            'notify_teachers' => $this->boolean('notify_teachers'),
            'effective_date' => $this->effective_date ?? now()->format('Y-m-d')
        ]);
    }
}
