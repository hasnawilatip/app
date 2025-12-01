<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMataPelajaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\MataPelajaran::class) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('mata_pelajaran', 'nama')
            ],
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode'),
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

        // Validate kode naming conventions
        if (!empty($data['kode']) && !empty($data['nama'])) {
            $kode = $data['kode'];
            $nama = $data['nama'];

            // Common subject codes validation
            $commonCodes = [
                'PAI' => 'Pendidikan Agama Islam',
                'MTK' => 'Matematika',
                'BI' => 'Bahasa Indonesia',
                'IPA' => 'Ilmu Pengetahuan Alam',
                'IPS' => 'Ilmu Pengetahuan Sosial',
                'PKN' => 'Pendidikan Kewarganegaraan',
                'SBK' => 'Seni Budaya',
                'PENJAS' => 'Pendidikan Jasmani'
            ];

            // Suggest better code if nama matches common subjects
            foreach ($commonCodes as $suggestedCode => $subjectName) {
                if (stripos($nama, $subjectName) !== false && $kode !== $suggestedCode) {
                    $validator->errors()->add('kode', 
                        "Untuk mata pelajaran '{$subjectName}', disarankan menggunakan kode '{$suggestedCode}'");
                    break;
                }
            }
        }
    }

    /**
     * Prepare the data for validation
     */
    protected function prepareForValidation(): void
    {
        // Auto-generate kode if not provided
        if (empty($this->kode) && !empty($this->nama)) {
            $kode = $this->generateKodeFromNama($this->nama);
            $this->merge(['kode' => $kode]);
        }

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

    /**
     * Generate kode from nama
     */
    private function generateKodeFromNama(string $nama): string
    {
        // Remove common words
        $nama = str_replace(['Pendidikan', 'Ilmu', 'Pengetahuan', 'dan'], '', $nama);
        
        $words = explode(' ', trim($nama));
        
        if (count($words) === 1) {
            return strtoupper(substr($words[0], 0, 3));
        } else {
            return strtoupper(implode('', array_map(function($word) {
                return substr($word, 0, 1);
            }, array_slice($words, 0, 4))));
        }
    }
}
