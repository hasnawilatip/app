<?php

namespace App\Http\Requests;

use App\Rules\ValidNISN;
use App\Rules\ValidIndonesianPhone;
use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'wali_id' => 'nullable|integer|exists:users,id', // Assuming wali_id references users table
            'nis' => 'required|unique:siswas,nis',
            'nisn' => ['required', 'string', 'unique:siswas,nisn', new ValidNISN()],
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date_format:Y-m-d',
            'tempat_lahir' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'no_telp' => ['required', 'unique:siswas,no_telp', new ValidIndonesianPhone()],
            'email' => 'required|unique:siswas,email',
            'agama' => 'required|string|max:10',
            'tanggal_masuk' => 'required|date_format:Y-m-d',
            'jurusan' => 'required|string|max:100',
            'kelas' => 'required|string|max:20',
            'angkatan' => 'required|integer|digits:4|min:2000|max:' . (date('Y') + 1),
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // 5120 KB = 5MB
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
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain.',
            'nisn.digits' => 'NISN harus terdiri dari 10 digit.',
            'nama.required' => 'Nama siswa wajib diisi.',
            'nama.max' => 'Nama siswa maksimal 255 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date_format' => 'Format tanggal lahir tidak valid.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.unique' => 'Nomor telepon sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'agama.required' => 'Agama wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date_format' => 'Format tanggal masuk tidak valid.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.digits' => 'Angkatan harus terdiri dari 4 digit.',
            'angkatan.min' => 'Angkatan minimal tahun 2000.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat: jpeg, png, atau jpg.',
            'foto.max' => 'Ukuran foto maksimal 5MB.'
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
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'nama' => 'nama siswa',
            'jenis_kelamin' => 'jenis kelamin',
            'tanggal_lahir' => 'tanggal lahir',
            'tempat_lahir' => 'tempat lahir',
            'alamat' => 'alamat',
            'no_telp' => 'nomor telepon',
            'email' => 'email',
            'agama' => 'agama',
            'tanggal_masuk' => 'tanggal masuk',
            'jurusan' => 'jurusan',
            'kelas' => 'kelas',
            'angkatan' => 'angkatan',
            'foto' => 'foto'
        ];
    }
}
