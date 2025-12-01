<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class KwitansiPembayaranController extends Controller
{
    public function show($id)
    {
        // Mengambil data pembayaran berdasarkan ID yang diberikan
        $pembayaran = Pembayaran::with('tagihan')->findOrFail($id);
        $pembayaran = Pembayaran::with('tagihan_details')->findOrFail($id);

        $data['pembayaran'] = $pembayaran;
        return view('operator.kwitansi_pembayaran', $data);
    }
}
