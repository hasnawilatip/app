<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get jadwal grouped by hari
        $jadwalGrouped = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->byLembaga($lembagaId)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        $hariUrutan = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('lembaga.academic.jadwal-pelajaran.index', compact('lembaga', 'jadwalGrouped', 'hariUrutan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get available options
        $kelasList = Kelas::byLembaga($lembagaId)->withCount('siswa')->get();
        $mataPelajaranList = MataPelajaran::byLembaga($lembagaId)->active()->get();
        $guruList = Guru::where('lembaga_id', $lembagaId)->where('status', true)->get();
        
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('lembaga.academic.jadwal-pelajaran.create', compact('lembaga', 'kelasList', 'mataPelajaranList', 'guruList', 'hariOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruang_kelas' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);

        $validated['lembaga_id'] = $lembagaId;
        $validated['status'] = $request->has('status') ? true : false;

        JadwalPelajaran::create($validated);

        return redirect()->route('lembaga.academic.jadwal-pelajaran.index', $lembagaId)
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jadwal = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru'])->findOrFail($id);

        return view('lembaga.academic.jadwal-pelajaran.show', compact('lembaga', 'jadwal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jadwal = JadwalPelajaran::findOrFail($id);
        
        // Get available options
        $kelasList = Kelas::byLembaga($lembagaId)->withCount('siswa')->get();
        $mataPelajaranList = MataPelajaran::byLembaga($lembagaId)->active()->get();
        $guruList = Guru::where('lembaga_id', $lembagaId)->where('status', true)->get();
        
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return view('lembaga.academic.jadwal-pelajaran.edit', compact('lembaga', 'jadwal', 'kelasList', 'mataPelajaranList', 'guruList', 'hariOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jadwal = JadwalPelajaran::findOrFail($id);
        
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruang_kelas' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);
        
        $validated['status'] = $request->has('status') ? true : false;

        $jadwal->update($validated);

        return redirect()->route('lembaga.academic.jadwal-pelajaran.index', $lembagaId)
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jadwal = JadwalPelajaran::findOrFail($id);

        $jadwal->delete();

        return redirect()->route('lembaga.academic.jadwal-pelajaran.index', $lembagaId)
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}
