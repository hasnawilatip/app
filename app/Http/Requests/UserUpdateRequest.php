<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
        $userId = $this->getUserId();
        
        return [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'nohp' => 'nullable|string|regex:/^[0-9+]{10,15}$/|unique:users,nohp,' . $userId,
            'password' => 'nullable|string|min:8|confirmed',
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
     * Get user ID from route parameter
     */
    private function getUserId()
    {
        $userParam = $this->route('user');
        
        // If it's already a numeric string, return it
        if (is_numeric($userParam)) {
            return $userParam;
        }
        
        // If it's a User model object, return the ID
        if (is_object($userParam) && isset($userParam->id)) {
            return $userParam->id;
        }
        
        // Try to get from URL segments as fallback
        $segments = $this->segments();
        foreach ($segments as $index => $segment) {
            if ($segment === 'users' && isset($segments[$index + 1]) && is_numeric($segments[$index + 1])) {
                return $segments[$index + 1];
            }
        }
        
        return null;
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
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'nohp.regex' => 'Format nomor HP tidak valid (10-15 digit)',
            'nohp.unique' => 'Nomor HP sudah terdaftar',
            'phone.regex' => 'Format nomor telepon tidak valid (10-15 digit)',
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan)',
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
            'nohp' => 'nomor HP',
            'phone' => 'nomor telepon',
            'jenis_kelamin' => 'jenis kelamin',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'initial_role' => 'role',
            'lembaga_id' => 'lembaga',
        ];
    }
}
