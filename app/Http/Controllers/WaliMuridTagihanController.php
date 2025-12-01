<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Auth;
use Illuminate\Http\Request;

class WaliMuridTagihanController extends Controller
{
    
    public function index()
    {
        //memanggil semua siswa berdasarkan Id
        $siswaId = Auth::user()->siswa->pluck('id');
        //memanggil data tagihan berdasarkan id siswa
        $tagihan = Tagihan::whereIn('siswa_id',$siswaId)->get();

    }
}
