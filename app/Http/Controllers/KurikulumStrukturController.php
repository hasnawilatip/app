<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KurikulumStruktur;
use App\Models\Jenjang;
use App\Models\MataPelajaran;
use Illuminate\Validation\Rule;

class KurikulumStrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KurikulumStruktur::with(['jenjang', 'mataPelajaran']);
        
        // Filter by jenjang
        if ($request->filled('jenjang_id')) {
            $query->where('jenjang_id', $request->jenjang_id);
        }
        
        // Filter by tingkat kelas
        if ($request->filled('tingkat_kelas')) {
            $query->where('tingkat_kelas', $request->tingkat_kelas);
        }
        
        // Filter by mata pelajaran
        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }
        
        // Filter by semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        // Filter by status wajib
        if ($request->filled('is_wajib')) {
            $query->where('is_wajib', $request->is_wajib === '1');
        }
        
        // Filter by status aktif
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }
        
        $kurikulumStruktur = $query->orderBy('jenjang_id')
                                  ->orderBy('tingkat_kelas')
                                  ->orderBy('jam_per_minggu', 'desc')
                                  ->paginate(25);
        
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        $mataPelajarans = MataPelajaran::active()->orderBy('nama')->get();
        
        return view('lembaga.master.kurikulum-struktur.index', compact(
            'kurikulumStruktur', 
            'jenjangs', 
            'mataPelajarans'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        $mataPelajarans = MataPelajaran::active()->orderBy('nama')->get();
        
        return view('lembaga.master.kurikulum-struktur.create', compact('jenjangs', 'mataPelajarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenjang_id' => 'required|exists:jenjang,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tingkat_kelas' => 'required|integer|min:1|max:12',
            'jam_per_minggu' => 'required|integer|min:1|max:10',
            'semester' => 'required|in:Ganjil,Genap,Kedua',
            'is_wajib' => 'boolean',
            'is_active' => 'boolean',
            'catatan' => 'nullable|string|max:500'
        ]);

        // Validate tingkat kelas is within jenjang range
        $jenjang = Jenjang::find($validated['jenjang_id']);
        if ($validated['tingkat_kelas'] < $jenjang->tingkat_awal || 
            $validated['tingkat_kelas'] > $jenjang->tingkat_akhir) {
            return back()->withErrors([
                'tingkat_kelas' => "Tingkat kelas harus antara {$jenjang->tingkat_awal} - {$jenjang->tingkat_akhir} untuk jenjang {$jenjang->nama}"
            ])->withInput();
        }

        // Check if combination already exists
        $exists = KurikulumStruktur::where('jenjang_id', $validated['jenjang_id'])
                                 ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
                                 ->where('tingkat_kelas', $validated['tingkat_kelas'])
                                 ->exists();

        if ($exists) {
            return back()->withErrors([
                'mata_pelajaran_id' => 'Mata pelajaran ini sudah ada dalam kurikulum untuk tingkat kelas yang sama'
            ])->withInput();
        }

        KurikulumStruktur::create([
            'jenjang_id' => $validated['jenjang_id'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'tingkat_kelas' => $validated['tingkat_kelas'],
            'jam_per_minggu' => $validated['jam_per_minggu'],
            'semester' => $validated['semester'],
            'is_wajib' => $request->boolean('is_wajib'),
            'is_active' => $request->boolean('is_active', true),
            'catatan' => $validated['catatan']
        ]);

        return redirect()->route('kurikulum-struktur.index')
            ->with('success', 'Kurikulum struktur berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KurikulumStruktur $kurikulumStruktur)
    {
        $kurikulumStruktur->load(['jenjang', 'mataPelajaran']);
        return view('lembaga.master.kurikulum-struktur.show', compact('kurikulumStruktur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KurikulumStruktur $kurikulumStruktur)
    {
        $kurikulumStruktur->load(['jenjang', 'mataPelajaran']);
        $jenjangs = Jenjang::active()->orderBy('tingkat_awal')->get();
        $mataPelajarans = MataPelajaran::active()->orderBy('nama')->get();
        
        return view('lembaga.master.kurikulum-struktur.edit', compact(
            'kurikulumStruktur', 
            'jenjangs', 
            'mataPelajarans'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KurikulumStruktur $kurikulumStruktur)
    {
        $validated = $request->validate([
            'jenjang_id' => 'required|exists:jenjang,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tingkat_kelas' => 'required|integer|min:1|max:12',
            'jam_per_minggu' => 'required|integer|min:1|max:10',
            'semester' => 'required|in:Ganjil,Genap,Kedua',
            'is_wajib' => 'boolean',
            'is_active' => 'boolean',
            'catatan' => 'nullable|string|max:500'
        ]);

        // Validate tingkat kelas is within jenjang range
        $jenjang = Jenjang::find($validated['jenjang_id']);
        if ($validated['tingkat_kelas'] < $jenjang->tingkat_awal || 
            $validated['tingkat_kelas'] > $jenjang->tingkat_akhir) {
            return back()->withErrors([
                'tingkat_kelas' => "Tingkat kelas harus antara {$jenjang->tingkat_awal} - {$jenjang->tingkat_akhir} untuk jenjang {$jenjang->nama}"
            ])->withInput();
        }

        // Check if combination already exists (excluding current record)
        $exists = KurikulumStruktur::where('jenjang_id', $validated['jenjang_id'])
                                 ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
                                 ->where('tingkat_kelas', $validated['tingkat_kelas'])
                                 ->where('id', '!=', $kurikulumStruktur->id)
                                 ->exists();

        if ($exists) {
            return back()->withErrors([
                'mata_pelajaran_id' => 'Mata pelajaran ini sudah ada dalam kurikulum untuk tingkat kelas yang sama'
            ])->withInput();
        }

        $kurikulumStruktur->update([
            'jenjang_id' => $validated['jenjang_id'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'tingkat_kelas' => $validated['tingkat_kelas'],
            'jam_per_minggu' => $validated['jam_per_minggu'],
            'semester' => $validated['semester'],
            'is_wajib' => $request->boolean('is_wajib'),
            'is_active' => $request->boolean('is_active', true),
            'catatan' => $validated['catatan']
        ]);

        return redirect()->route('kurikulum-struktur.index')
            ->with('success', 'Kurikulum struktur berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KurikulumStruktur $kurikulumStruktur)
    {
        try {
            $kurikulumStruktur->delete();
            
            return redirect()->route('kurikulum-struktur.index')
                ->with('success', 'Kurikulum struktur berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('kurikulum-struktur.index')
                ->with('error', 'Kurikulum struktur tidak dapat dihapus karena sedang digunakan.');
        }
    }

    /**
     * Toggle status kurikulum struktur
     */
    public function toggleStatus(KurikulumStruktur $kurikulumStruktur)
    {
        $kurikulumStruktur->update([
            'is_active' => !$kurikulumStruktur->is_active
        ]);

        $status = $kurikulumStruktur->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('kurikulum-struktur.index')
            ->with('success', "Kurikulum struktur berhasil {$status}.");
    }

    /**
     * Get kurikulum by jenjang for AJAX
     */
    public function getByJenjang(Request $request)
    {
        $jenjangId = $request->jenjang_id;
        $struktur = KurikulumStruktur::getStructureByJenjang($jenjangId);
        
        return response()->json($struktur);
    }

    /**
     * Bulk import kurikulum structure
     */
    public function bulkImport(Request $request)
    {
        $validated = $request->validate([
            'jenjang_id' => 'required|exists:jenjang,id',
            'tingkat_kelas' => 'required|integer|min:1|max:12',
            'mata_pelajaran' => 'required|array|min:1',
            'mata_pelajaran.*' => 'exists:mata_pelajaran,id'
        ]);

        $jenjang = Jenjang::find($validated['jenjang_id']);
        $created = 0;
        $skipped = 0;

        foreach ($validated['mata_pelajaran'] as $mataPelajaranId) {
            // Check if already exists
            if (KurikulumStruktur::existsInKurikulum($validated['jenjang_id'], $mataPelajaranId, $validated['tingkat_kelas'])) {
                $skipped++;
                continue;
            }

            // Get default values from mata_pelajaran_jenjang if exists
            $mataPelajaran = MataPelajaran::find($mataPelajaranId);
            $pivotData = $mataPelajaran->jenjang()->where('jenjang_id', $validated['jenjang_id'])->first();
            
            KurikulumStruktur::create([
                'jenjang_id' => $validated['jenjang_id'],
                'mata_pelajaran_id' => $mataPelajaranId,
                'tingkat_kelas' => $validated['tingkat_kelas'],
                'jam_per_minggu' => $pivotData ? $pivotData->pivot->jam_per_minggu : 2,
                'semester' => $pivotData ? $pivotData->pivot->semester : 'Kedua',
                'is_wajib' => $pivotData ? $pivotData->pivot->is_wajib : true,
                'is_active' => true
            ]);

            $created++;
        }

        return redirect()->route('kurikulum-struktur.index')
            ->with('success', "Berhasil menambahkan {$created} mata pelajaran ke kurikulum. {$skipped} mata pelajaran sudah ada.");
    }
}
