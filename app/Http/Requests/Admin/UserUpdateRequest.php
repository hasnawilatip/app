<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
        $userId = $this->route('user') ?? $this->user;
        
        return [
            'name' => 'required|string|max:255|min:2',
            'email' => 'required|string|email|max:255|unique:users,email,' . $userId,
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ],
            'phone' => 'nullable|string|max:20|regex:/^[0-9+]{10,15}$/',
            'nohp' => 'nullable|string|max:20|regex:/^[0-9+]{10,15}$/',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date|before:today',
            'alamat' => 'nullable|string|max:500',
            'status' => 'boolean',
        ];
    }

    /**
     * Get custom validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Nama wajib diisi',
            'name.min' => 'Nama minimal 2 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 8 karakter',
            'password.regex' => 'Password harus mengandung huruf besar, kecil, dan angka',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'phone.regex' => 'Format nomor telepon tidak valid (contoh: 08123456789)',
            'nohp.regex' => 'Format nomor HP tidak valid (contoh: 08123456789)',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'alamat.max' => 'Alamat maksimal 500 karakter',
        ];
    }

    /**
     * Get custom attribute names
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'password',
            'phone' => 'nomor telepon',
            'nohp' => 'nomor HP',
            'jenis_kelamin' => 'jenis kelamin',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'status' => 'status',
        ];
    }
}
