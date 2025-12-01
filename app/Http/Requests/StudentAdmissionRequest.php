<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentAdmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'lembaga']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $action = $this->route()->getActionMethod();
        
        switch ($action) {
            case 'store':
                return $this->storeRules();
            case 'update':
                return $this->updateRules();
            case 'bulkOperation':
                return $this->bulkOperationRules();
            case 'processAutoSelection':
                return $this->autoSelectionRules();
            default:
                return [];
        }
    }

    /**
     * Rules for storing new admission
     */
    protected function storeRules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:500',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'penghasilan_ortu' => 'nullable|numeric|min:0',
            'jenjang_tujuan' => 'required|in:SD,SMP,SMA,SMK',
            'asal_sekolah' => 'nullable|string|max:255',
            'rata_rata_nilai' => 'nullable|numeric|min:0|max:100',
            'prestasi' => 'nullable|string|max:1000',
            'file_foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'file_akte' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'surat_rekomendasi' => 'nullable|file|mimes:pdf|max:5120',
            'periode_pendaftaran' => 'required|string|max:50'
        ];
    }

    /**
     * Rules for updating admission
     */
    protected function updateRules(): array
    {
        $rules = $this->storeRules();
        
        // Make some fields optional for updates
        $rules['nama_lengkap'] = 'sometimes|required|string|max:255';
        $rules['tempat_lahir'] = 'sometimes|required|string|max:100';
        $rules['tanggal_lahir'] = 'sometimes|required|date|before:today';
        $rules['jenis_kelamin'] = 'sometimes|required|in:L,P';
        $rules['alamat'] = 'sometimes|required|string|max:500';
        $rules['nama_ayah'] = 'sometimes|required|string|max:255';
        $rules['nama_ibu'] = 'sometimes|required|string|max:255';
        $rules['jenjang_tujuan'] = 'sometimes|required|in:SD,SMP,SMA,SMK';
        $rules['periode_pendaftaran'] = 'sometimes|required|string|max:50';
        
        // Add status update rules
        $rules['status'] = 'sometimes|in:menunggu,verifikasi,diterima,ditolak';
        $rules['keterangan'] = 'sometimes|nullable|string|max:1000';
        
        return $rules;
    }

    /**
     * Rules for bulk operations
     */
    protected function bulkOperationRules(): array
    {
        return [
            'operation' => 'required|in:approve,reject,move_to_verification,update_status,delete',
            'pendaftar_ids' => 'required|array|min:1',
            'pendaftar_ids.*' => 'integer|exists:penerimaan_siswa_barus,id',
            'data' => 'sometimes|array',
            'data.status' => 'sometimes|in:menunggu,verifikasi,diterima,ditolak',
            'data.keterangan' => 'sometimes|nullable|string|max:1000',
            'data.alasan' => 'sometimes|nullable|string|max:500'
        ];
    }

    /**
     * Rules for auto selection process
     */
    protected function autoSelectionRules(): array
    {
        return [
            'min_nilai' => 'sometimes|numeric|min:0|max:100',
            'max_usia' => 'sometimes|integer|min:5|max:25',
            'jenjang' => 'sometimes|in:SD,SMP,SMA,SMK',
            'passing_score' => 'sometimes|numeric|min:0|max:100',
            'usia_ideal' => 'sometimes|integer|min:5|max:25',
            'prioritas_lokal' => 'sometimes|boolean',
            'max_capacity' => 'sometimes|integer|min:1|max:500',
            'criteria_weights' => 'sometimes|array',
            'criteria_weights.academic' => 'sometimes|numeric|min:0|max:1',
            'criteria_weights.age' => 'sometimes|numeric|min:0|max:1',
            'criteria_weights.documents' => 'sometimes|numeric|min:0|max:1',
            'criteria_weights.additional' => 'sometimes|numeric|min:0|max:1'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P',
            'alamat.required' => 'Alamat wajib diisi',
            'email.email' => 'Format email tidak valid',
            'nama_ayah.required' => 'Nama ayah wajib diisi',
            'nama_ibu.required' => 'Nama ibu wajib diisi',
            'penghasilan_ortu.numeric' => 'Penghasilan harus berupa angka',
            'jenjang_tujuan.required' => 'Jenjang tujuan wajib dipilih',
            'jenjang_tujuan.in' => 'Jenjang tujuan tidak valid',
            'rata_rata_nilai.numeric' => 'Rata-rata nilai harus berupa angka',
            'rata_rata_nilai.max' => 'Rata-rata nilai maksimal 100',
            'file_foto.image' => 'File foto harus berupa gambar',
            'file_foto.mimes' => 'File foto harus berformat jpeg, jpg, atau png',
            'file_foto.max' => 'File foto maksimal 2MB',
            'file_akte.mimes' => 'File akte harus berformat pdf, jpg, jpeg, atau png',
            'file_akte.max' => 'File akte maksimal 5MB',
            'file_kk.mimes' => 'File KK harus berformat pdf, jpg, jpeg, atau png',
            'file_kk.max' => 'File KK maksimal 5MB',
            'file_ijazah.mimes' => 'File ijazah harus berformat pdf, jpg, jpeg, atau png',
            'file_ijazah.max' => 'File ijazah maksimal 5MB',
            'surat_rekomendasi.mimes' => 'Surat rekomendasi harus berformat pdf',
            'surat_rekomendasi.max' => 'Surat rekomendasi maksimal 5MB',
            'periode_pendaftaran.required' => 'Periode pendaftaran wajib diisi',
            'operation.required' => 'Operasi wajib dipilih',
            'operation.in' => 'Operasi tidak valid',
            'pendaftar_ids.required' => 'ID pendaftar wajib diisi',
            'pendaftar_ids.array' => 'ID pendaftar harus berupa array',
            'pendaftar_ids.min' => 'Minimal 1 pendaftar harus dipilih',
            'pendaftar_ids.*.exists' => 'Pendaftar tidak ditemukan',
            'min_nilai.numeric' => 'Nilai minimal harus berupa angka',
            'max_usia.integer' => 'Usia maksimal harus berupa angka',
            'passing_score.numeric' => 'Passing score harus berupa angka'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Normalize phone number
        if ($this->has('no_telepon')) {
            $phone = preg_replace('/[^0-9+]/', '', $this->no_telepon);
            $this->merge(['no_telepon' => $phone]);
        }
        
        // Set default values for auto selection
        if ($this->route()->getActionMethod() === 'processAutoSelection') {
            $this->merge([
                'passing_score' => $this->passing_score ?? 70,
                'usia_ideal' => $this->usia_ideal ?? 15,
                'prioritas_lokal' => $this->boolean('prioritas_lokal', false)
            ]);
        }
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Validate age range based on jenjang
            if ($this->has(['tanggal_lahir', 'jenjang_tujuan'])) {
                $age = now()->diffInYears($this->tanggal_lahir);
                $ageRanges = [
                    'SD' => [5, 12],
                    'SMP' => [11, 15],
                    'SMA' => [14, 18],
                    'SMK' => [14, 18]
                ];
                
                $jenjang = $this->jenjang_tujuan;
                if (isset($ageRanges[$jenjang])) {
                    [$minAge, $maxAge] = $ageRanges[$jenjang];
                    if ($age < $minAge || $age > $maxAge) {
                        $validator->errors()->add('tanggal_lahir', 
                            "Usia untuk {$jenjang} harus antara {$minAge}-{$maxAge} tahun");
                    }
                }
            }
        });
    }
}
