<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJenjangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('jenjang')) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $jenjangId = $this->route('jenjang')->id ?? null;

        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('jenjang', 'nama')->ignore($jenjangId),
                'regex:/^[A-Z]{2,3}$/' // Must be 2-3 uppercase letters (MI, MTS, MA)
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenjang', 'nama_lengkap')->ignore($jenjangId)
            ],
            'tingkat_awal' => [
                'required',
                'integer',
                'min:1',
                'max:12',
                'lt:tingkat_akhir' // Must be less than tingkat_akhir
            ],
            'tingkat_akhir' => [
                'required',
                'integer',
                'min:2',
                'max:12',
                'gt:tingkat_awal' // Must be greater than tingkat_awal
            ],
            'has_jurusan' => 'boolean',
            'has_ujian_nasional' => 'boolean',
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('jenjang', 'kode')->ignore($jenjangId),
                'regex:/^[A-Z0-9_-]+$/' // Alphanumeric uppercase with dash/underscore
            ],
            'deskripsi' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenjang wajib diisi.',
            'nama.unique' => 'Nama jenjang sudah digunakan.',
            'nama.regex' => 'Nama jenjang harus berupa 2-3 huruf kapital (contoh: MI, MTS, MA).',
            'nama_lengkap.required' => 'Nama lengkap jenjang wajib diisi.',
            'nama_lengkap.unique' => 'Nama lengkap jenjang sudah digunakan.',
            'tingkat_awal.required' => 'Tingkat awal wajib diisi.',
            'tingkat_awal.lt' => 'Tingkat awal harus lebih kecil dari tingkat akhir.',
            'tingkat_akhir.required' => 'Tingkat akhir wajib diisi.',
            'tingkat_akhir.gt' => 'Tingkat akhir harus lebih besar dari tingkat awal.',
            'kode.required' => 'Kode jenjang wajib diisi.',
            'kode.unique' => 'Kode jenjang sudah digunakan.',
            'kode.regex' => 'Kode jenjang hanya boleh berisi huruf kapital, angka, dash, atau underscore.',
        ];
    }

    /**
     * Get custom attributes for validator errors
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama jenjang',
            'nama_lengkap' => 'nama lengkap',
            'tingkat_awal' => 'tingkat awal',
            'tingkat_akhir' => 'tingkat akhir',
            'has_jurusan' => 'memiliki jurusan',
            'has_ujian_nasional' => 'memiliki ujian nasional',
            'kode' => 'kode jenjang',
            'deskripsi' => 'deskripsi',
            'is_active' => 'status aktif'
        ];
    }

    /**
     * Handle a failed validation attempt
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        // Add business logic validation
        $this->validateBusinessRules($validator);
        
        parent::failedValidation($validator);
    }

    /**
     * Additional business rule validations
     */
    private function validateBusinessRules(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        $data = $this->all();
        $jenjang = $this->route('jenjang');

        // Check if jenjang has related data that would prevent changes
        if ($jenjang) {
            // Check if jenjang has lembaga
            $hasLembaga = $jenjang->lembaga()->exists();
            
            // Check if jenjang has mata pelajaran
            $hasMataPelajaran = $jenjang->mataPelajaran()->exists();

            // Prevent changing tingkat range if it has related data
            if ($hasLembaga || $hasMataPelajaran) {
                $currentTingkatAwal = $jenjang->tingkat_awal;
                $currentTingkatAkhir = $jenjang->tingkat_akhir;
                $newTingkatAwal = (int) $data['tingkat_awal'];
                $newTingkatAkhir = (int) $data['tingkat_akhir'];

                if ($currentTingkatAwal !== $newTingkatAwal || $currentTingkatAkhir !== $newTingkatAkhir) {
                    $validator->errors()->add('tingkat_awal', 
                        'Tidak dapat mengubah tingkat karena jenjang ini sudah memiliki data lembaga atau mata pelajaran terkait');
                }
            }
        }

        // Validate standard jenjang ranges
        if (!empty($data['tingkat_awal']) && !empty($data['tingkat_akhir'])) {
            $tingkatAwal = (int) $data['tingkat_awal'];
            $tingkatAkhir = (int) $data['tingkat_akhir'];
            
            // Standard jenjang validation
            $standardRanges = [
                'MI' => [1, 6],
                'MTS' => [7, 9], 
                'MA' => [10, 12]
            ];

            if (!empty($data['nama']) && isset($standardRanges[$data['nama']])) {
                $expectedRange = $standardRanges[$data['nama']];
                if ($tingkatAwal !== $expectedRange[0] || $tingkatAkhir !== $expectedRange[1]) {
                    $validator->errors()->add('tingkat_awal', 
                        "Untuk jenjang {$data['nama']}, tingkat harus {$expectedRange[0]}-{$expectedRange[1]}");
                }
            }
        }
    }

    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'has_jurusan' => $this->boolean('has_jurusan'),
            'has_ujian_nasional' => $this->boolean('has_ujian_nasional'),
            'is_active' => $this->boolean('is_active', true)
        ]);
    }
}
