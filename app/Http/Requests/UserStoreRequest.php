<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
        return [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            'phone' => 'nullable|string|regex:/^[0-9+]{10,15}$/',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date|before:today',
            'alamat' => 'nullable|string|max:500',
            'status' => 'boolean',
            'initial_role' => 'nullable|string|in:admin,admin_lembaga,guru,wali_murid',
            'lembaga_id' => 'nullable|exists:lembaga,id|required_if:initial_role,admin_lembaga|required_if:initial_role,guru|required_if:initial_role,wali_murid'
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'Nama minimal 2 karakter',
            'name.max' => 'Nama maksimal 255 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'password.regex' => 'Password harus mengandung minimal 1 huruf kecil, 1 huruf besar, dan 1 angka',
            'phone.regex' => 'Format nomor telepon tidak valid (10-15 digit)',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'alamat.max' => 'Alamat maksimal 500 karakter',
            'initial_role.in' => 'Role yang dipilih tidak valid',
            'lembaga_id.exists' => 'Lembaga yang dipilih tidak valid',
            'lembaga_id.required_if' => 'Lembaga wajib dipilih untuk role non-admin',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'password',
            'phone' => 'nomor telepon',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'initial_role' => 'role',
            'lembaga_id' => 'lembaga',
        ];
    }
}
