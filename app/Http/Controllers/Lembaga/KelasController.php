<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get kelas grouped by tingkat/jenjang with relationships
        $kelasGrouped = Kelas::with(['tahunAjaran', 'guruWali', 'siswa'])
            ->byLembaga($lembagaId)
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get()
            ->groupBy('tingkat');

        // Calculate statistics per tingkat
        $statistik = [];
        foreach ($kelasGrouped as $tingkat => $kelasList) {
            $totalKelas = $kelasList->count();
            $totalSiswa = $kelasList->sum(function ($kelas) {
                return $kelas->siswa ? $kelas->siswa->count() : 0;
            });
            $totalKapasitas = $kelasList->sum('kapasitas');
            
            $statistik[$tingkat] = [
                'total_kelas' => $totalKelas,
                'total_siswa' => $totalSiswa,
                'total_kapasitas' => $totalKapasitas,
                'presentase_terisi' => $totalKapasitas > 0 ? round(($totalSiswa / $totalKapasitas) * 100, 1) : 0
            ];
        }

        // Get education level names based on institution type
        $tingkatNames = $lembaga->tingkat_names;

        return view('lembaga.academic.kelas.index', compact('lembaga', 'kelasGrouped', 'statistik', 'tingkatNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get active tahun ajaran (global, not per lembaga)
        $tahunAjarans = TahunAjaran::where('is_active', true)->get();
            
        // Get guru for wali kelas (all users from this lembaga)
        $gurus = User::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->get();

        return view('lembaga.academic.kelas.create', compact('lembaga', 'tahunAjarans', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|integer|min:1|max:12',
            'jurusan' => 'nullable|string|max:255',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'kapasitas' => 'required|integer|min:1|max:100'
        ]);

        $validated['lembaga_id'] = $lembagaId;
        $validated['status'] = true;

        Kelas::create($validated);

        return redirect()
            ->route('lembaga.academic.kelas.index', ['lembaga' => $lembagaId])
            ->with('success', 'Kelas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelas = Kelas::with(['tahunAjaran', 'guruWali', 'siswa'])
            ->where('lembaga_id', $lembagaId)
            ->findOrFail($id);

        return view('lembaga.academic.kelas.show', compact('lembaga', 'kelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelas = Kelas::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        $tahunAjarans = TahunAjaran::get();
        $gurus = User::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->get();

        return view('lembaga.academic.kelas.edit', compact('lembaga', 'kelas', 'tahunAjarans', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelas = Kelas::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|integer|min:1|max:12',
            'jurusan' => 'nullable|string|max:255',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'kapasitas' => 'required|integer|min:1|max:100',
            'status' => 'boolean'
        ]);

        $kelas->update($validated);

        return redirect()
            ->route('lembaga.academic.kelas.index', ['lembaga' => $lembagaId])
            ->with('success', 'Kelas berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelas = Kelas::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        // Check if kelas has students
        if ($kelas->siswa()->count() > 0) {
            return redirect()
                ->route('lembaga.academic.kelas.index', ['lembaga' => $lembagaId])
                ->with('error', 'Tidak dapat menghapus kelas yang masih memiliki siswa');
        }

        $kelas->delete();

        return redirect()
            ->route('lembaga.academic.kelas.index', ['lembaga' => $lembagaId])
            ->with('success', 'Kelas berhasil dihapus');
    }
}
