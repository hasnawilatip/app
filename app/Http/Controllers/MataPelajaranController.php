<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\Jenjang;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MataPelajaran::with('jenjang');
        
        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }
        
        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        
        // Filter by kelompok
        if ($request->filled('kelompok')) {
            $query->where('kelompok', $request->kelompok);
        }
        
        // Filter by jenjang
        if ($request->filled('jenjang_id')) {
            $query->whereHas('jenjang', function($q) use ($request) {
                $q->where('jenjang.id', $request->jenjang_id);
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $mataPelajaran = $query->orderBy('nama')->paginate(20);
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        
        return view('lembaga.master.mata-pelajaran.index', compact('mataPelajaran', 'jenjangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        return view('lembaga.master.mata-pelajaran.create', compact('jenjangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:20|unique:mata_pelajaran,kode',
            'kategori' => 'required|in:Umum,Agama,Peminatan,Muatan Lokal',
            'kelompok' => 'required|in:A,B,C',
            'is_wajib' => 'boolean',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
            'jenjang' => 'required|array|min:1',
            'jenjang.*' => 'exists:jenjang,id',
            'jam_per_minggu' => 'array',
            'jam_per_minggu.*' => 'integer|min:1|max:10',
            'tingkat_kelas' => 'array',
            'tingkat_kelas.*' => 'array',
            'semester' => 'array',
            'semester.*' => 'in:Ganjil,Genap,Kedua'
        ]);

        $mataPelajaran = MataPelajaran::create([
            'nama' => $validated['nama'],
            'kode' => $validated['kode'],
            'kategori' => $validated['kategori'],
            'kelompok' => $validated['kelompok'],
            'is_wajib' => $request->boolean('is_wajib'),
            'deskripsi' => $validated['deskripsi'],
            'is_active' => $request->boolean('is_active', true)
        ]);

        // Attach to jenjang with pivot data
        foreach ($validated['jenjang'] as $jenjangId) {
            $jenjang = Jenjang::find($jenjangId);
            $tingkatKelas = $request->input("tingkat_kelas.{$jenjangId}", $jenjang->tingkat_kelas);
            
            $mataPelajaran->jenjang()->attach($jenjangId, [
                'tingkat_kelas' => json_encode($tingkatKelas),
                'jam_per_minggu' => $request->input("jam_per_minggu.{$jenjangId}", 2),
                'is_wajib' => $request->boolean('is_wajib'),
                'semester' => $request->input("semester.{$jenjangId}", 'Kedua')
            ]);
        }

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->load('jenjang');
        return view('lembaga.master.mata-pelajaran.show', compact('mataPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->load('jenjang');
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        return view('lembaga.master.mata-pelajaran.edit', compact('mataPelajaran', 'jenjangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => ['required', 'string', 'max:20', Rule::unique('mata_pelajaran', 'kode')->ignore($mataPelajaran->id)],
            'kategori' => 'required|in:Umum,Agama,Peminatan,Muatan Lokal',
            'kelompok' => 'required|in:A,B,C',
            'is_wajib' => 'boolean',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
            'jenjang' => 'required|array|min:1',
            'jenjang.*' => 'exists:jenjang,id',
            'jam_per_minggu' => 'array',
            'jam_per_minggu.*' => 'integer|min:1|max:10',
            'tingkat_kelas' => 'array',
            'tingkat_kelas.*' => 'array',
            'semester' => 'array',
            'semester.*' => 'in:Ganjil,Genap,Kedua'
        ]);

        $mataPelajaran->update([
            'nama' => $validated['nama'],
            'kode' => $validated['kode'],
            'kategori' => $validated['kategori'],
            'kelompok' => $validated['kelompok'],
            'is_wajib' => $request->boolean('is_wajib'),
            'deskripsi' => $validated['deskripsi'],
            'is_active' => $request->boolean('is_active', true)
        ]);

        // Sync jenjang relationships
        $syncData = [];
        foreach ($validated['jenjang'] as $jenjangId) {
            $jenjang = Jenjang::find($jenjangId);
            $tingkatKelas = $request->input("tingkat_kelas.{$jenjangId}", $jenjang->tingkat_kelas);
            
            $syncData[$jenjangId] = [
                'tingkat_kelas' => json_encode($tingkatKelas),
                'jam_per_minggu' => $request->input("jam_per_minggu.{$jenjangId}", 2),
                'is_wajib' => $request->boolean('is_wajib'),
                'semester' => $request->input("semester.{$jenjangId}", 'Kedua')
            ];
        }
        
        $mataPelajaran->jenjang()->sync($syncData);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataPelajaran $mataPelajaran)
    {
        try {
            $mataPelajaran->jenjang()->detach();
            $mataPelajaran->delete();
            
            return redirect()->route('mata-pelajaran.index')
                ->with('success', 'Mata pelajaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('mata-pelajaran.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena sedang digunakan.');
        }
    }

    /**
     * Toggle status mata pelajaran
     */
    public function toggleStatus(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->update([
            'is_active' => !$mataPelajaran->is_active
        ]);

        $status = $mataPelajaran->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('mata-pelajaran.index')
            ->with('success', "Mata pelajaran berhasil {$status}.");
    }
}
