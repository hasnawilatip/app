<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Pembayaran;

class ValidatePembayaranRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id' => 'required|exists:pembayarans,id'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $pembayaran = Pembayaran::with(['siswa', 'detailTagihans'])
                ->find($this->id);

            if (!$pembayaran->siswa) {
                $validator->errors()->add('id', 'Data siswa tidak ditemukan');
            }

            if ($pembayaran->detailTagihans->isEmpty()) {
                $validator->errors()->add('id', 'Tidak ada detail tagihan');
            }
        });
    }
}
