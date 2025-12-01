<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

trait HasFormValidation
{
    /**
     * Get validation rules for Siswa
     */
    public function getSiswaValidationRules($isUpdate = false): array
    {
        $rules = [
            'nama' => 'required|string|max:255',
            'nisn' => 'nullable|string|unique:siswa,nisn' . ($isUpdate ? ',{{id}}' : ''),
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|min:10',
            'no_telp' => 'nullable|string|regex:/^[\d\-\+\(\)\s]+$/|min:10|max:15',
            'email' => 'nullable|email|unique:siswa,email' . ($isUpdate ? ',{{id}}' : ''),
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
        ];

        return $rules;
    }

    /**
     * Get validation messages for Siswa
     */
    public function getSiswaValidationMessages(): array
    {
        return [
            'nama.required' => 'Nama lengkap harus diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'nisn.unique' => 'NISN sudah terdaftar.',
            'kelas_id.required' => 'Kelas harus dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'no_telp.regex' => 'Format nomor telepon tidak valid.',
            'no_telp.min' => 'Nomor telepon minimal 10 karakter.',
            'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'agama.required' => 'Agama harus dipilih.',
            'agama.in' => 'Agama yang dipilih tidak valid.',
            'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini.',
        ];
    }

    /**
     * Get validation rules for Guru
     */
    public function getGuruValidationRules($isUpdate = false): array
    {
        return [
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|unique:guru,nip' . ($isUpdate ? ',{{id}}' : ''),
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|min:10',
            'no_telp' => 'required|string|regex:/^[\d\-\+\(\)\s]+$/|min:10|max:15',
            'email' => 'nullable|email|unique:guru,email' . ($isUpdate ? ',{{id}}' : ''),
            'mata_pelajaran' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:100',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
        ];
    }

    /**
     * Get validation messages for Guru
     */
    public function getGuruValidationMessages(): array
    {
        return [
            'nama.required' => 'Nama lengkap harus diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'no_telp.required' => 'Nomor telepon harus diisi.',
            'no_telp.regex' => 'Format nomor telepon tidak valid.',
            'no_telp.min' => 'Nomor telepon minimal 10 karakter.',
            'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'mata_pelajaran.required' => 'Mata pelajaran harus diisi.',
            'mata_pelajaran.max' => 'Mata pelajaran tidak boleh lebih dari 255 karakter.',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir harus diisi.',
            'pendidikan_terakhir.max' => 'Pendidikan terakhir tidak boleh lebih dari 100 karakter.',
            'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini.',
        ];
    }

    /**
     * Get validation rules for Lembaga
     */
    public function getLembagaValidationRules($isUpdate = false): array
    {
        return [
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:TK,SD,SMP,SMA,SMK,MA,MI,MTs',
            'alamat' => 'required|string|min:10',
            'phone' => 'nullable|string|regex:/^[\d\-\+\(\)\s]+$/|min:10|max:15',
            'email' => 'nullable|email|unique:lembaga,email' . ($isUpdate ? ',{{id}}' : ''),
            'kepala_sekolah' => 'required|string|max:255',
            'kode_lembaga' => 'required|string|max:20|unique:lembaga,kode_lembaga' . ($isUpdate ? ',{{id}}' : ''),
            'yayasan_id' => 'required|exists:yayasan,id',
        ];
    }

    /**
     * Get validation messages for Lembaga
     */
    public function getLembagaValidationMessages(): array
    {
        return [
            'nama.required' => 'Nama lembaga harus diisi.',
            'nama.max' => 'Nama lembaga tidak boleh lebih dari 255 karakter.',
            'jenis.required' => 'Jenis lembaga harus dipilih.',
            'jenis.in' => 'Jenis lembaga tidak valid.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'phone.min' => 'Nomor telepon minimal 10 karakter.',
            'phone.max' => 'Nomor telepon maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'kepala_sekolah.required' => 'Nama kepala sekolah harus diisi.',
            'kepala_sekolah.max' => 'Nama kepala sekolah tidak boleh lebih dari 255 karakter.',
            'kode_lembaga.required' => 'Kode lembaga harus diisi.',
            'kode_lembaga.max' => 'Kode lembaga tidak boleh lebih dari 20 karakter.',
            'kode_lembaga.unique' => 'Kode lembaga sudah terdaftar.',
            'yayasan_id.required' => 'Yayasan harus dipilih.',
            'yayasan_id.exists' => 'Yayasan yang dipilih tidak valid.',
        ];
    }

    /**
     * Validate request with custom rules and messages
     */
    public function validateWithCustomMessages(Request $request, array $rules, array $messages)
    {
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('validation_error', 'Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.');
        }

        return null;
    }

    /**
     * Get field configurations for forms
     */
    public function getRequiredFields($formType): array
    {
        $fields = [
            'siswa' => [
                'nama' => 'Nama Lengkap',
                'kelas_id' => 'Kelas',
                'jenis_kelamin' => 'Jenis Kelamin',
                'tempat_lahir' => 'Tempat Lahir',
                'tanggal_lahir' => 'Tanggal Lahir',
                'alamat' => 'Alamat',
                'agama' => 'Agama',
                'tanggal_masuk' => 'Tanggal Masuk',
            ],
            'guru' => [
                'nama' => 'Nama Lengkap',
                'jenis_kelamin' => 'Jenis Kelamin',
                'tempat_lahir' => 'Tempat Lahir',
                'tanggal_lahir' => 'Tanggal Lahir',
                'alamat' => 'Alamat',
                'no_telp' => 'Nomor Telepon',
                'mata_pelajaran' => 'Mata Pelajaran',
                'pendidikan_terakhir' => 'Pendidikan Terakhir',
                'tanggal_masuk' => 'Tanggal Masuk',
            ],
            'lembaga' => [
                'nama' => 'Nama Lembaga',
                'jenis' => 'Jenis Lembaga',
                'alamat' => 'Alamat',
                'kepala_sekolah' => 'Kepala Sekolah',
                'kode_lembaga' => 'Kode Lembaga',
                'yayasan_id' => 'Yayasan',
            ]
        ];

        return $fields[$formType] ?? [];
    }
}
