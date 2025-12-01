<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMataPelajaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('mata_pelajaran')) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $mataPelajaranId = $this->route('mata_pelajaran')->id ?? null;

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mata_pelajaran', 'nama')->ignore($mataPelajaranId)
            ],
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode')->ignore($mataPelajaranId),
                'regex:/^[A-Z0-9_-]+$/', // Alphanumeric uppercase with dash/underscore
                'min:2'
            ],
            'kategori' => [
                'required',
                Rule::in(['Umum', 'Agama', 'Peminatan', 'Muatan Lokal'])
            ],
            'kelompok' => [
                'required',
                Rule::in(['A', 'B', 'C'])
            ],
            'is_wajib' => 'boolean',
            'deskripsi' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            
            // Jenjang configuration validation
            'jenjang' => 'required|array|min:1',
            'jenjang.*.id' => 'required|exists:jenjang,id',
            'jenjang.*.tingkat_kelas' => 'required|array|min:1',
            'jenjang.*.tingkat_kelas.*' => 'integer|min:1|max:12',
            'jenjang.*.jam_per_minggu' => 'required|integer|min:1|max:10',
            'jenjang.*.is_wajib' => 'boolean',
            'jenjang.*.semester' => [
                'required',
                Rule::in(['Ganjil', 'Genap', 'Kedua'])
            ]
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama mata pelajaran wajib diisi.',
            'nama.unique' => 'Nama mata pelajaran sudah digunakan.',
            'kode.required' => 'Kode mata pelajaran wajib diisi.',
            'kode.unique' => 'Kode mata pelajaran sudah digunakan.',
            'kode.regex' => 'Kode hanya boleh berisi huruf kapital, angka, dash, atau underscore.',
            'kode.min' => 'Kode minimal 2 karakter.',
            'kategori.required' => 'Kategori mata pelajaran wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'kelompok.required' => 'Kelompok mata pelajaran wajib dipilih.',
            'kelompok.in' => 'Kelompok yang dipilih tidak valid.',
            'jenjang.required' => 'Minimal pilih satu jenjang.',
            'jenjang.*.id.required' => 'ID jenjang wajib diisi.',
            'jenjang.*.id.exists' => 'Jenjang yang dipilih tidak valid.',
            'jenjang.*.tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'jenjang.*.tingkat_kelas.min' => 'Minimal pilih satu tingkat kelas.',
            'jenjang.*.jam_per_minggu.required' => 'Jam per minggu wajib diisi.',
            'jenjang.*.jam_per_minggu.min' => 'Jam per minggu minimal 1.',
            'jenjang.*.jam_per_minggu.max' => 'Jam per minggu maksimal 10.',
            'jenjang.*.semester.required' => 'Semester wajib dipilih.',
            'jenjang.*.semester.in' => 'Semester yang dipilih tidak valid.',
        ];
    }

    /**
     * Get custom attributes for validator errors
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama mata pelajaran',
            'kode' => 'kode mata pelajaran',
            'kategori' => 'kategori',
            'kelompok' => 'kelompok',
            'is_wajib' => 'mata pelajaran wajib',
            'deskripsi' => 'deskripsi',
            'is_active' => 'status aktif',
            'jenjang' => 'jenjang',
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
        $mataPelajaran = $this->route('mata_pelajaran');

        // Check if mata pelajaran has related data that would prevent major changes
        if ($mataPelajaran) {
            // Check if mata pelajaran is used in jadwal, nilai, etc.
            // This would require checking related tables like jadwal_pelajaran, nilai, etc.
            
            // For now, we'll check if changing from wajib to non-wajib
            if ($mataPelajaran->is_wajib && !($data['is_wajib'] ?? true)) {
                $validator->errors()->add('is_wajib', 
                    'Tidak dapat mengubah mata pelajaran wajib menjadi tidak wajib jika sudah ada data terkait');
            }
        }

        // Validate kategori-kelompok combinations
        if (!empty($data['kategori']) && !empty($data['kelompok'])) {
            $validCombinations = [
                'Agama' => ['A'], // Agama usually in group A
                'Umum' => ['A', 'B'], // General subjects in A or B
                'Peminatan' => ['C'], // Specialization usually in group C
                'Muatan Lokal' => ['A', 'B', 'C'] // Local content can be anywhere
            ];

            $kategori = $data['kategori'];
            $kelompok = $data['kelompok'];

            if (isset($validCombinations[$kategori]) && 
                !in_array($kelompok, $validCombinations[$kategori])) {
                $allowedGroups = implode(', ', $validCombinations[$kategori]);
                $validator->errors()->add('kelompok', 
                    "Kategori {$kategori} biasanya masuk kelompok: {$allowedGroups}");
            }
        }

        // Validate jenjang-specific rules
        if (!empty($data['jenjang'])) {
            foreach ($data['jenjang'] as $index => $jenjangData) {
                if (empty($jenjangData['id'])) continue;

                // Get jenjang info
                $jenjang = \App\Models\Jenjang::find($jenjangData['id']);
                if (!$jenjang) continue;

                // Validate tingkat kelas range
                if (!empty($jenjangData['tingkat_kelas'])) {
                    foreach ($jenjangData['tingkat_kelas'] as $tingkat) {
                        if ($tingkat < $jenjang->tingkat_awal || $tingkat > $jenjang->tingkat_akhir) {
                            $validator->errors()->add("jenjang.{$index}.tingkat_kelas", 
                                "Tingkat {$tingkat} tidak valid untuk jenjang {$jenjang->nama} (range: {$jenjang->tingkat_awal}-{$jenjang->tingkat_akhir})");
                        }
                    }
                }

                // Validate jam per minggu based on kelompok and jenjang
                if (!empty($jenjangData['jam_per_minggu']) && !empty($data['kelompok'])) {
                    $jamPerMinggu = (int) $jenjangData['jam_per_minggu'];
                    $kelompok = $data['kelompok'];
                    
                    // Standard jam guidelines
                    $standardJam = [
                        'A' => ['min' => 2, 'max' => 6], // Core subjects
                        'B' => ['min' => 2, 'max' => 8], // Math/Science
                        'C' => ['min' => 3, 'max' => 6]  // Specialization
                    ];

                    if (isset($standardJam[$kelompok])) {
                        $standard = $standardJam[$kelompok];
                        if ($jamPerMinggu < $standard['min'] || $jamPerMinggu > $standard['max']) {
                            $validator->errors()->add("jenjang.{$index}.jam_per_minggu", 
                                "Untuk kelompok {$kelompok}, jam per minggu biasanya {$standard['min']}-{$standard['max']}");
                        }
                    }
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
            'is_wajib' => $this->boolean('is_wajib', true),
            'is_active' => $this->boolean('is_active', true)
        ]);

        // Process jenjang data
        if ($this->has('jenjang')) {
            $jenjang = $this->get('jenjang');
            foreach ($jenjang as $index => $jenjangData) {
                $jenjang[$index]['is_wajib'] = $this->boolean("jenjang.{$index}.is_wajib", true);
            }
            $this->merge(['jenjang' => $jenjang]);
        }
    }
}
