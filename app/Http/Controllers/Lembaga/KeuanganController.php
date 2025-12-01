<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $lembagaId = $request->current_lembaga_id ?? auth()->user()->lembaga_id;
        $lembaga = Lembaga::with(['yayasan'])->findOrFail($lembagaId);

        return view('lembaga.keuangan.index', compact('lembaga'));
    }
}
