<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class NaikKelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get current active tahun ajaran
        $tahunAjaranAktif = TahunAjaran::where('is_active', true)->first();
        
        // Get kelas data with student counts
        $kelasData = Kelas::with(['siswa', 'tahunAjaran'])
            ->byLembaga($lembagaId)
            ->get()
            ->groupBy('tingkat');

        return view('lembaga.academic.naik-kelas.index', compact('lembaga', 'kelasData', 'tahunAjaranAktif'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.academic.naik-kelas.create', compact('lembaga'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        // Implementation for bulk class promotion
        return redirect()->route('lembaga.academic.naik-kelas.index', $lembagaId)
            ->with('success', 'Proses naik kelas berhasil dilakukan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.academic.naik-kelas.show', compact('lembaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.academic.naik-kelas.edit', compact('lembaga'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        return redirect()->route('lembaga.academic.naik-kelas.index', $lembagaId)
            ->with('success', 'Data naik kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        return redirect()->route('lembaga.academic.naik-kelas.index', $lembagaId)
            ->with('success', 'Data naik kelas berhasil dihapus.');
    }
}
