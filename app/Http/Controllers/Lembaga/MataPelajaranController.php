<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get mata pelajaran grouped by jenis
        $mataPelajaranGrouped = MataPelajaran::with(['lembaga'])
            ->byLembaga($lembagaId)
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get()
            ->groupBy('jenis');

        // Get education level names
        $jenisNames = ['Wajib', 'Pilihan', 'Muatan Lokal']; // Common subject types

        return view('lembaga.academic.mata-pelajaran.index', compact('lembaga', 'mataPelajaranGrouped', 'jenisNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.academic.mata-pelajaran.create', compact('lembaga'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:10|unique:mata_pelajaran,kode',
            'kelompok' => 'required|in:Wajib,Pilihan,Muatan Lokal',
            'tingkat' => 'required|integer|min:1|max:12',
            'jam_per_minggu' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'keterangan' => 'nullable|string'
        ]);

        $validated['lembaga_id'] = $lembagaId;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        MataPelajaran::create($validated);

        return redirect()->route('lembaga.academic.mata-pelajaran.index', $lembagaId)
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mataPelajaran = MataPelajaran::with(['lembaga'])->findOrFail($id);

        return view('lembaga.academic.mata-pelajaran.show', compact('lembaga', 'mataPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mataPelajaran = MataPelajaran::findOrFail($id);

        return view('lembaga.academic.mata-pelajaran.edit', compact('lembaga', 'mataPelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mataPelajaran = MataPelajaran::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:10|unique:mata_pelajaran,kode,' . $id,
            'kelompok' => 'required|in:Wajib,Pilihan,Muatan Lokal',
            'tingkat' => 'required|integer|min:1|max:12',
            'jam_per_minggu' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'keterangan' => 'nullable|string'
        ]);
        
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $mataPelajaran->update($validated);

        return redirect()->route('lembaga.academic.mata-pelajaran.index', $lembagaId)
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mataPelajaran = MataPelajaran::findOrFail($id);

        $mataPelajaran->delete();

        return redirect()->route('lembaga.academic.mata-pelajaran.index', $lembagaId)
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
