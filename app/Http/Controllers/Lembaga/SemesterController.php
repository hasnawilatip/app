<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get semesters with their tahun ajaran
        $semesterList = Semester::with('tahunAjaran')
            ->whereHas('tahunAjaran', function($query) {
                // You might want to filter by lembaga if needed
            })
            ->orderBy('tahun_ajaran_id', 'desc')
            ->orderBy('nama', 'asc')
            ->get();
            
        return view('lembaga.semester.index', compact('lembaga', 'semesterList'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')->get();
        
        return view('lembaga.semester.create', compact('lembaga', 'tahunAjaranList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'required|boolean'
        ]);

        Semester::create([
            'nama' => $request->nama,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active
        ]);

        return redirect()->route('lembaga.academic.semester.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Semester berhasil ditambahkan.');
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
        $semester = Semester::with('tahunAjaran')->findOrFail($id);
        
        return view('lembaga.semester.show', compact('lembaga', 'semester'));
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
        $semester = Semester::findOrFail($id);
        $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')->get();
        
        return view('lembaga.semester.edit', compact('lembaga', 'semester', 'tahunAjaranList'));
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
        $semester = Semester::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'is_active' => 'required|boolean'
        ]);

        $semester->update([
            'nama' => $request->nama,
            'tahun_ajaran_id' => $request->tahun_ajaran_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'is_active' => $request->is_active
        ]);

        return redirect()->route('lembaga.academic.semester.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Semester berhasil diperbarui.');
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
        $semester = Semester::findOrFail($id);
        
        $semester->delete();
        
        return redirect()->route('lembaga.academic.semester.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Semester berhasil dihapus.');
    }
}
