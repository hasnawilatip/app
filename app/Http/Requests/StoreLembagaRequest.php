<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLembagaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Check if user is authenticated and has admin role
        if (!auth()->check()) {
            return false;
        }
        
        $user = auth()->user();
        $userRoles = \App\Models\UserRole::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();
            
        return $userRoles->contains('role_name', 'admin') || 
               $userRoles->contains('role_name', 'superadmin');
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
                'max:255',
                'min:5'
            ],
            'nama_singkat' => [
                'required',
                'string',
                'max:20',
                'unique:lembaga,nama_singkat'
            ],
            'jenjang' => [
                'required',
                'in:TK,PAUD,SD,SMP,SMA,SMK,MA,MI,MTs'
            ],
            'npsn' => [
                'nullable',
                'string',
                'max:20',
                'unique:lembaga,npsn'
            ],
            'nsm' => [
                'nullable',
                'string',
                'max:20',
                'unique:lembaga,nsm'
            ],
            'alamat' => [
                'required',
                'string',
                'max:500'
            ],
            'kota' => [
                'required',
                'string',
                'max:100'
            ],
            'provinsi' => [
                'required',
                'string',
                'max:100'
            ],
            'kode_pos' => [
                'nullable',
                'string',
                'max:10',
                'regex:/^[0-9]{5}$/'
            ],
            'telepon' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+]?[0-9\-\(\)\s]+$/'
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:lembaga,email'
            ],
            'website' => [
                'nullable',
                'url',
                'max:255'
            ],
            'kepala_sekolah' => [
                'nullable',
                'string',
                'max:255'
            ],
            'tahun_berdiri' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y')
            ],
            'akreditasi' => [
                'nullable',
                'in:A,B,C,Belum Terakreditasi'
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
            'nama.required' => 'Nama lembaga wajib diisi.',
            'nama.min' => 'Nama lembaga minimal 5 karakter.',
            'nama.max' => 'Nama lembaga maksimal 255 karakter.',
            'nama_singkat.required' => 'Nama singkat wajib diisi.',
            'nama_singkat.max' => 'Nama singkat maksimal 20 karakter.',
            'nama_singkat.unique' => 'Nama singkat sudah digunakan oleh lembaga lain.',
            'jenjang.required' => 'Jenjang pendidikan wajib dipilih.',
            'jenjang.in' => 'Jenjang pendidikan tidak valid.',
            'npsn.unique' => 'NPSN sudah digunakan oleh lembaga lain.',
            'nsm.unique' => 'NSM sudah digunakan oleh lembaga lain.',
            'alamat.required' => 'Alamat lembaga wajib diisi.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
            'kota.required' => 'Kota wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',
            'kode_pos.regex' => 'Kode pos harus terdiri dari 5 digit angka.',
            'telepon.regex' => 'Format nomor telepon tidak valid.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh lembaga lain.',
            'website.url' => 'Format website tidak valid.',
            'tahun_berdiri.min' => 'Tahun berdiri minimal 1900.',
            'tahun_berdiri.max' => 'Tahun berdiri tidak boleh lebih dari tahun ini.',
            'akreditasi.in' => 'Status akreditasi tidak valid.'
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
            'nama' => 'nama lembaga',
            'nama_singkat' => 'nama singkat',
            'jenjang' => 'jenjang pendidikan',
            'npsn' => 'NPSN',
            'nsm' => 'NSM',
            'alamat' => 'alamat',
            'kota' => 'kota',
            'provinsi' => 'provinsi',
            'kode_pos' => 'kode pos',
            'telepon' => 'telepon',
            'email' => 'email',
            'website' => 'website',
            'kepala_sekolah' => 'kepala sekolah',
            'tahun_berdiri' => 'tahun berdiri',
            'akreditasi' => 'akreditasi',
            'status' => 'status'
        ];
    }
}
