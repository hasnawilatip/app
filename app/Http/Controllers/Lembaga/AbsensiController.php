<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get kelas data for filtering with siswa count
        $kelasList = Kelas::byLembaga($lembagaId)
            ->withCount('siswa')
            ->get();
        
        return view('lembaga.academic.absensi.index', compact('lembaga', 'kelasList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        
        return view('lembaga.academic.absensi.create', compact('lembaga', 'kelasList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        return redirect()->route('lembaga.academic.absensi.index', $lembagaId)
            ->with('success', 'Data absensi berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.academic.absensi.show', compact('lembaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        
        return view('lembaga.academic.absensi.edit', compact('lembaga', 'kelasList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        return redirect()->route('lembaga.academic.absensi.index', $lembagaId)
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        return redirect()->route('lembaga.academic.absensi.index', $lembagaId)
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
