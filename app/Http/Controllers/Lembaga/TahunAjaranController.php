<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lembagaId = $request->route('lembaga');
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get all tahun ajaran (since they are global, not lembaga-specific)
        $tahunAjaranList = TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();
        
        return view('lembaga.tahun_ajaran.index', compact('lembaga', 'tahunAjaranList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $lembagaId = $request->route('lembaga');
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.tahun_ajaran.create', compact('lembaga'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $lembagaId = $request->route('lembaga');
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'required|boolean',
            'keterangan' => 'nullable|string'
        ]);

        TahunAjaran::create([
            'nama' => $request->nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('lembaga.academic.tahun-ajaran.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        return view('lembaga.tahun_ajaran.show', compact('lembaga', 'tahunAjaran'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        return view('lembaga.tahun_ajaran.edit', compact('lembaga', 'tahunAjaran'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'required|boolean',
            'keterangan' => 'nullable|string'
        ]);

        $tahunAjaran->update([
            'nama' => $request->nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('lembaga.academic.tahun-ajaran.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        $tahunAjaran->delete();
        
        return redirect()->route('lembaga.academic.tahun-ajaran.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
