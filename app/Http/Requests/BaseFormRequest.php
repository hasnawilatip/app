<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseFormRequest extends FormRequest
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
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        // For API requests, return JSON response
        if ($this->expectsJson()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $validator->errors(),
                'status_code' => 422
            ], 422));
        }

        // For web requests, use default behavior (redirect with errors)
        parent::failedValidation($validator);
    }

    /**
     * Get custom error messages that apply to all requests
     *
     * @return array
     */
    public function commonMessages()
    {
        return [
            'required' => 'Field :attribute wajib diisi.',
            'string' => 'Field :attribute harus berupa teks.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'max' => ':attribute tidak boleh lebih dari :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat: :values.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'date' => 'Format :attribute tidak valid.',
            'integer' => ':attribute harus berupa angka.',
            'boolean' => ':attribute harus berupa true/false.',
            'in' => ':attribute yang dipilih tidak valid.',
            'regex' => 'Format :attribute tidak valid.',
            'digits' => ':attribute harus terdiri dari :digits digit.',
            'url' => 'Format :attribute harus berupa URL yang valid.',
            'after_or_equal' => ':attribute tidak boleh sebelum :date.',
            'before_or_equal' => ':attribute tidak boleh setelah :date.',
        ];
    }

    /**
     * Merge common messages with specific messages
     *
     * @return array
     */
    public function messages()
    {
        return array_merge($this->commonMessages(), $this->specificMessages());
    }

    /**
     * Get specific messages for the request
     * Override this method in child classes
     *
     * @return array
     */
    protected function specificMessages()
    {
        return [];
    }

    /**
     * Get common attributes
     *
     * @return array
     */
    public function commonAttributes()
    {
        return [
            'nama' => 'nama',
            'email' => 'email',
            'password' => 'password',
            'password_confirmation' => 'konfirmasi password',
            'alamat' => 'alamat',
            'telepon' => 'telepon',
            'no_telp' => 'nomor telepon',
            'tanggal' => 'tanggal',
            'status' => 'status',
            'keterangan' => 'keterangan',
            'gambar' => 'gambar',
            'foto' => 'foto',
        ];
    }

    /**
     * Merge common attributes with specific attributes
     *
     * @return array
     */
    public function attributes()
    {
        return array_merge($this->commonAttributes(), $this->specificAttributes());
    }

    /**
     * Get specific attributes for the request
     * Override this method in child classes
     *
     * @return array
     */
    protected function specificAttributes()
    {
        return [];
    }
}
