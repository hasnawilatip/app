<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $siswaId = $this->route('siswa') ? $this->route('siswa')->id : null;
        
        return [
            'nama' => 'required|string|max:255',
            'nisn' => 'nullable|string|unique:siswas,nisn' . ($siswaId ? ',' . $siswaId : ''),
            'kelas_id' => 'required|exists:kelas,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|min:10',
            'no_telp' => 'nullable|string|regex:/^[\d\-\+\(\)\s]+$/|min:10|max:15',
            'email' => 'nullable|email|unique:siswas,email' . ($siswaId ? ',' . $siswaId : ''),
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
            'nama_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap harus diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'nisn.unique' => 'NISN sudah terdaftar di sistem.',
            'kelas_id.required' => 'Kelas harus dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'alamat.required' => 'Alamat harus diisi dan tidak boleh kosong.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'no_telp.regex' => 'Format nomor telepon tidak valid. Gunakan angka, spasi, atau tanda hubung.',
            'no_telp.min' => 'Nomor telepon minimal 10 karakter.',
            'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar di sistem.',
            'agama.required' => 'Agama harus dipilih.',
            'agama.in' => 'Agama yang dipilih tidak valid.',
            'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini.',
            'nama_ayah.max' => 'Nama ayah tidak boleh lebih dari 255 karakter.',
            'nama_ibu.max' => 'Nama ibu tidak boleh lebih dari 255 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPEG, PNG, JPG, atau GIF.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama lengkap',
            'nisn' => 'NISN',
            'kelas_id' => 'kelas',
            'jenis_kelamin' => 'jenis kelamin',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'no_telp' => 'nomor telepon',
            'email' => 'email',
            'agama' => 'agama',
            'tanggal_masuk' => 'tanggal masuk',
            'nama_ayah' => 'nama ayah',
            'nama_ibu' => 'nama ibu',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Terdapat kesalahan dalam pengisian form.',
                    'errors' => $validator->errors(),
                ], 422)
            );
        }

        // For web requests, redirect back with errors and a flash message
        throw new HttpResponseException(
            redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('validation_error', 'Terdapat kesalahan dalam pengisian form. Silakan periksa field yang bertanda merah.')
        );
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Clean up phone number
        if ($this->has('no_telp')) {
            $this->merge([
                'no_telp' => preg_replace('/[^\d\-\+\(\)\s]/', '', $this->no_telp),
            ]);
        }

        // Clean up NISN - only numbers
        if ($this->has('nisn')) {
            $this->merge([
                'nisn' => preg_replace('/[^0-9]/', '', $this->nisn),
            ]);
        }

        // Trim spaces from text fields
        $textFields = ['nama', 'tempat_lahir', 'alamat', 'email', 'nama_ayah', 'nama_ibu'];
        $cleanedData = [];
        
        foreach ($textFields as $field) {
            if ($this->has($field)) {
                $cleanedData[$field] = trim($this->input($field));
            }
        }
        
        if (!empty($cleanedData)) {
            $this->merge($cleanedData);
        }
    }
}
