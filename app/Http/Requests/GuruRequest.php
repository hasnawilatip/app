<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class GuruRequest extends FormRequest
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
        $guruId = $this->route('guru') ? $this->route('guru')->id : null;
        
        return [
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|unique:guru,nip' . ($guruId ? ',' . $guruId : ''),
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|min:10',
            'no_telp' => 'required|string|regex:/^[\d\-\+\(\)\s]+$/|min:10|max:15',
            'email' => 'nullable|email|unique:guru,email' . ($guruId ? ',' . $guruId : ''),
            'mata_pelajaran' => 'required|string|max:255',
            'pendidikan_terakhir' => 'required|string|max:100',
            'tanggal_masuk' => 'required|date|before_or_equal:today',
            'gaji_pokok' => 'nullable|numeric|min:0',
            'status_kepegawaian' => 'required|in:PNS,Honorer,Kontrak,Tetap',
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
            'nip.unique' => 'NIP sudah terdaftar di sistem.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'alamat.required' => 'Alamat harus diisi dan tidak boleh kosong.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'no_telp.required' => 'Nomor telepon harus diisi.',
            'no_telp.regex' => 'Format nomor telepon tidak valid. Gunakan angka, spasi, atau tanda hubung.',
            'no_telp.min' => 'Nomor telepon minimal 10 karakter.',
            'no_telp.max' => 'Nomor telepon maksimal 15 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar di sistem.',
            'mata_pelajaran.required' => 'Mata pelajaran harus diisi.',
            'mata_pelajaran.max' => 'Mata pelajaran tidak boleh lebih dari 255 karakter.',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir harus diisi.',
            'pendidikan_terakhir.max' => 'Pendidikan terakhir tidak boleh lebih dari 100 karakter.',
            'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini.',
            'gaji_pokok.numeric' => 'Gaji pokok harus berupa angka.',
            'gaji_pokok.min' => 'Gaji pokok tidak boleh kurang dari 0.',
            'status_kepegawaian.required' => 'Status kepegawaian harus dipilih.',
            'status_kepegawaian.in' => 'Status kepegawaian tidak valid.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama lengkap',
            'nip' => 'NIP',
            'jenis_kelamin' => 'jenis kelamin',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'no_telp' => 'nomor telepon',
            'email' => 'email',
            'mata_pelajaran' => 'mata pelajaran',
            'pendidikan_terakhir' => 'pendidikan terakhir',
            'tanggal_masuk' => 'tanggal masuk',
            'gaji_pokok' => 'gaji pokok',
            'status_kepegawaian' => 'status kepegawaian',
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

        // Clean up NIP - only numbers
        if ($this->has('nip')) {
            $this->merge([
                'nip' => preg_replace('/[^0-9]/', '', $this->nip),
            ]);
        }

        // Format gaji_pokok
        if ($this->has('gaji_pokok')) {
            $gaji = str_replace(['Rp', '.', ',', ' '], '', $this->gaji_pokok);
            if (is_numeric($gaji)) {
                $this->merge(['gaji_pokok' => $gaji]);
            }
        }

        // Trim spaces from text fields
        $textFields = ['nama', 'tempat_lahir', 'alamat', 'email', 'mata_pelajaran', 'pendidikan_terakhir'];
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
