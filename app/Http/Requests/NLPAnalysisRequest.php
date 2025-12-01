<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NLPAnalysisRequest extends FormRequest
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
        return [
            'text' => 'required|string|min:10|max:5000',
            'type' => 'required|in:general,teacher_student,parent_communication,academic',
            'context' => 'sometimes|array',
            'context.teacher_id' => 'sometimes|integer|exists:gurus,id',
            'context.student_id' => 'sometimes|integer|exists:siswas,id',
            'context.subject' => 'sometimes|string|max:100',
            'analysis_depth' => 'sometimes|in:basic,detailed,comprehensive',
            'include_sentiment' => 'sometimes|boolean',
            'include_keywords' => 'sometimes|boolean',
            'include_emotions' => 'sometimes|boolean',
            'language' => 'sometimes|in:id,en'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'text.required' => 'Teks untuk analisis harus diisi',
            'text.min' => 'Teks minimal 10 karakter',
            'text.max' => 'Teks maksimal 5000 karakter',
            'type.required' => 'Tipe analisis harus dipilih',
            'type.in' => 'Tipe analisis tidak valid',
            'context.teacher_id.exists' => 'Guru tidak ditemukan',
            'context.student_id.exists' => 'Siswa tidak ditemukan',
            'analysis_depth.in' => 'Kedalaman analisis tidak valid',
            'language.in' => 'Bahasa tidak didukung'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'analysis_depth' => $this->analysis_depth ?? 'basic',
            'include_sentiment' => $this->boolean('include_sentiment', true),
            'include_keywords' => $this->boolean('include_keywords', true),
            'include_emotions' => $this->boolean('include_emotions', false),
            'language' => $this->language ?? 'id'
        ]);
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        
        // Clean text
        if (isset($validated['text'])) {
            $validated['text'] = trim(strip_tags($validated['text']));
        }
        
        return $validated;
    }
}
