<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class SppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.financial.spp.index', compact('lembaga'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Ambil kelas berdasarkan lembaga dengan nama gabungan
        $kelasList = Kelas::where('lembaga_id', $lembagaId)
                          ->with('tahunAjaran')
                          ->orderBy('tingkat')
                          ->orderBy('nama')
                          ->get()
                          ->mapWithKeys(function ($kelas) {
                              $namaLengkap = $kelas->nama;
                              if ($kelas->jurusan) {
                                  $namaLengkap .= ' - ' . $kelas->jurusan;
                              }
                              if ($kelas->tahunAjaran) {
                                  $namaLengkap .= ' (' . $kelas->tahunAjaran->nama . ')';
                              }
                              return [$kelas->id => $namaLengkap];
                          });
        
        // Ambil tahun ajaran yang aktif
        $tahunAjaranList = TahunAjaran::where('is_active', true)
                                     ->orWhere('is_active', 1)
                                     ->orderBy('nama', 'desc')
                                     ->pluck('nama', 'id');
        
        // Jika tidak ada tahun ajaran aktif, ambil semua
        if ($tahunAjaranList->isEmpty()) {
            $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')
                                         ->pluck('nama', 'id');
        }
        
        return view('lembaga.financial.spp.create', compact('lembaga', 'kelasList', 'tahunAjaranList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:januari,februari,maret,april,mei,juni,juli,agustus,september,oktober,november,desember',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'jatuh_tempo' => 'required|date',
            'denda_per_hari' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,non_aktif,draft',
            'keterangan' => 'nullable|string',
        ]);

        return redirect()->route('lembaga.financial.spp.index', $lembagaId)
            ->with('success', 'Data SPP berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        return view('lembaga.financial.spp.show', compact('lembaga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Ambil kelas berdasarkan lembaga dengan nama gabungan
        $kelasList = Kelas::where('lembaga_id', $lembagaId)
                          ->with('tahunAjaran')
                          ->orderBy('tingkat')
                          ->orderBy('nama')
                          ->get()
                          ->mapWithKeys(function ($kelas) {
                              $namaLengkap = $kelas->nama;
                              if ($kelas->jurusan) {
                                  $namaLengkap .= ' - ' . $kelas->jurusan;
                              }
                              if ($kelas->tahunAjaran) {
                                  $namaLengkap .= ' (' . $kelas->tahunAjaran->nama . ')';
                              }
                              return [$kelas->id => $namaLengkap];
                          });
        
        // Ambil tahun ajaran yang aktif
        $tahunAjaranList = TahunAjaran::where('is_active', true)
                                     ->orWhere('is_active', 1)
                                     ->orderBy('nama', 'desc')
                                     ->pluck('nama', 'id');
        
        // Jika tidak ada tahun ajaran aktif, ambil semua
        if ($tahunAjaranList->isEmpty()) {
            $tahunAjaranList = TahunAjaran::orderBy('nama', 'desc')
                                         ->pluck('nama', 'id');
        }
        
        return view('lembaga.financial.spp.edit', compact('lembaga', 'kelasList', 'tahunAjaranList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:januari,februari,maret,april,mei,juni,juli,agustus,september,oktober,november,desember',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'semester' => 'required|in:ganjil,genap',
            'jatuh_tempo' => 'required|date',
            'denda_per_hari' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,non_aktif,draft',
            'keterangan' => 'nullable|string',
        ]);

        return redirect()->route('lembaga.financial.spp.index', $lembagaId)
            ->with('success', 'Data SPP berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        return redirect()->route('lembaga.financial.spp.index', $lembagaId)
            ->with('success', 'Data SPP berhasil dihapus.');
    }
}
