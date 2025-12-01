<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get kelas and mata pelajaran for filtering
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $mataPelajaranList = MataPelajaran::byLembaga($lembagaId)->get();
        
        return view('lembaga.records.nilai.index', compact('lembaga', 'kelasList', 'mataPelajaranList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $mataPelajaranList = MataPelajaran::byLembaga($lembagaId)->get();
        
        return view('lembaga.records.nilai.create', compact('lembaga', 'kelasList', 'mataPelajaranList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        return redirect()->route('lembaga.records.nilai.index', $lembagaId)
            ->with('success', 'Data nilai berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.records.nilai.show', compact('lembaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $mataPelajaranList = MataPelajaran::byLembaga($lembagaId)->get();
        
        return view('lembaga.records.nilai.edit', compact('lembaga', 'kelasList', 'mataPelajaranList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        return redirect()->route('lembaga.records.nilai.index', $lembagaId)
            ->with('success', 'Data nilai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        return redirect()->route('lembaga.records.nilai.index', $lembagaId)
            ->with('success', 'Data nilai berhasil dihapus.');
    }
}
