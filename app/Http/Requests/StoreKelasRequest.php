<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100'
            ],
            'tingkat' => [
                'required',
                'integer',
                'min:1',
                'max:12'
            ],
            'lembaga_id' => [
                'required',
                'exists:lembaga,id'
            ],
            'jurusan_id' => [
                'nullable',
                'exists:jurusan,id'
            ],
            'wali_kelas' => [
                'nullable',
                'exists:users,id'
            ],
            'tahun_ajaran_id' => [
                'required',
                'exists:tahun_ajaran,id'
            ],
            'semester_id' => [
                'required',
                'exists:semester,id'
            ],
            'kapasitas' => [
                'required',
                'integer',
                'min:1',
                'max:50'
            ],
            'ruangan' => [
                'nullable',
                'string',
                'max:100'
            ],
            'status' => [
                'required',
                'boolean'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nama.required' => 'Nama kelas wajib diisi.',
            'nama.max' => 'Nama kelas maksimal 100 karakter.',
            'tingkat.required' => 'Tingkat kelas wajib diisi.',
            'tingkat.min' => 'Tingkat kelas minimal 1.',
            'tingkat.max' => 'Tingkat kelas maksimal 12.',
            'lembaga_id.required' => 'Lembaga wajib dipilih.',
            'lembaga_id.exists' => 'Lembaga yang dipilih tidak valid.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
            'wali_kelas.exists' => 'Wali kelas yang dipilih tidak valid.',
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran yang dipilih tidak valid.',
            'semester_id.required' => 'Semester wajib dipilih.',
            'semester_id.exists' => 'Semester yang dipilih tidak valid.',
            'kapasitas.required' => 'Kapasitas kelas wajib diisi.',
            'kapasitas.min' => 'Kapasitas kelas minimal 1 siswa.',
            'kapasitas.max' => 'Kapasitas kelas maksimal 50 siswa.',
            'ruangan.max' => 'Nama ruangan maksimal 100 karakter.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'nama' => 'nama kelas',
            'tingkat' => 'tingkat kelas',
            'lembaga_id' => 'lembaga',
            'jurusan_id' => 'jurusan',
            'wali_kelas' => 'wali kelas',
            'tahun_ajaran_id' => 'tahun ajaran',
            'semester_id' => 'semester',
            'kapasitas' => 'kapasitas',
            'ruangan' => 'ruangan',
            'status' => 'status'
        ];
    }
}
