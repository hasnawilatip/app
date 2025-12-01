<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeritaRequest extends FormRequest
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
            'judul' => [
                'required',
                'string',
                'max:255',
                'min:10'
            ],
            'konten' => [
                'required',
                'string',
                'min:50'
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:500'
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048' // 2MB
            ],
            'status' => [
                'required',
                'in:draft,published,archived'
            ],
            'kategori' => [
                'required',
                'in:umum,prestasi,pengumuman,akademik,non-akademik'
            ],
            'lembaga_id' => [
                'nullable',
                'exists:lembaga,id'
            ],
            'is_featured' => [
                'boolean'
            ],
            'published_at' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'tags' => [
                'nullable',
                'array'
            ],
            'tags.*' => [
                'string',
                'max:50'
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
            'judul.required' => 'Judul berita wajib diisi.',
            'judul.min' => 'Judul berita minimal 10 karakter.',
            'judul.max' => 'Judul berita maksimal 255 karakter.',
            'konten.required' => 'Konten berita wajib diisi.',
            'konten.min' => 'Konten berita minimal 50 karakter.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat: jpeg, png, jpg, atau gif.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            'status.required' => 'Status berita wajib dipilih.',
            'status.in' => 'Status berita tidak valid.',
            'kategori.required' => 'Kategori berita wajib dipilih.',
            'kategori.in' => 'Kategori berita tidak valid.',
            'lembaga_id.exists' => 'Lembaga yang dipilih tidak valid.',
            'published_at.after_or_equal' => 'Tanggal publikasi tidak boleh di masa lalu.',
            'tags.*.max' => 'Tag maksimal 50 karakter.'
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
            'judul' => 'judul berita',
            'konten' => 'konten berita',
            'excerpt' => 'ringkasan',
            'gambar' => 'gambar',
            'status' => 'status',
            'kategori' => 'kategori',
            'lembaga_id' => 'lembaga',
            'is_featured' => 'berita unggulan',
            'published_at' => 'tanggal publikasi',
            'tags' => 'tag'
        ];
    }
}
