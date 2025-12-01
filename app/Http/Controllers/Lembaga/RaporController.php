<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Semester;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get kelas and semester for filtering
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $semesterList = Semester::all();
        $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')->get();
        
        return view('lembaga.records.rapor.index', compact('lembaga', 'kelasList', 'semesterList', 'tahunAjaranList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $semesterList = Semester::all();
        $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')->get();
        
        return view('lembaga.records.rapor.create', compact('lembaga', 'kelasList', 'semesterList', 'tahunAjaranList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        return redirect()->route('lembaga.records.rapor.index', $lembagaId)
            ->with('success', 'Rapor berhasil digenerate.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.records.rapor.show', compact('lembaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::byLembaga($lembagaId)->get();
        $semesterList = Semester::all();
        $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')->get();
        
        return view('lembaga.records.rapor.edit', compact('lembaga', 'kelasList', 'semesterList', 'tahunAjaranList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        return redirect()->route('lembaga.records.rapor.index', $lembagaId)
            ->with('success', 'Rapor berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        return redirect()->route('lembaga.records.rapor.index', $lembagaId)
            ->with('success', 'Rapor berhasil dihapus.');
    }
}
