<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Tagihan;
use App\Models\TagihanDetail;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\JenisBiaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TagihanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($lembaga_id)
    {
        $lembaga = Lembaga::findOrFail($lembaga_id);
        
        // Get tagihan for this lembaga through siswa relationship
        $tagihan = Tagihan::whereHas('siswa.kelasRelation', function ($query) use ($lembaga_id) {
            $query->where('lembaga_id', $lembaga_id);
        })
        ->with(['siswa.kelasRelation', 'tagihanDetails', 'pembayaran'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('lembaga.financial.tagihan.index', compact('lembaga', 'tagihan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($lembaga_id)
    {
        $lembaga = Lembaga::findOrFail($lembaga_id);
        
        // Get siswa for this lembaga (optional for bulk generation)
        // Only get siswa that have kelas relation to avoid null errors
        $siswa = Siswa::where(function($query) use ($lembaga_id) {
                // Option 1: Siswa through kelas
                $query->whereHas('kelasRelation', function ($q) use ($lembaga_id) {
                    $q->where('lembaga_id', $lembaga_id);
                })
                // Option 2: Or siswa with lembaga_id directly if the field exists
                ->orWhere('lembaga_id', $lembaga_id);
            })
            ->with(['kelasRelation' => function($query) {
                $query->select('id', 'nama', 'tingkat', 'lembaga_id');
            }])
            ->select('id', 'nama', 'nis', 'kelas_id', 'lembaga_id')
            ->get();
        
        // Get tahun ajaran
        $tahunAjaran = \App\Models\TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();
        
        // Get kelas for this lembaga
        $kelas = \App\Models\Kelas::where('lembaga_id', $lembaga_id)
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();
        
        // Get jenis biaya for this lembaga
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembaga_id)
            ->where('status', 1) // Use integer 1 for aktif
            ->get();

        return view('lembaga.financial.tagihan.create', compact('lembaga', 'siswa', 'tahunAjaran', 'kelas', 'jenisBiaya'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $lembaga_id)
    {
        try {
            $request->validate([
                'siswa_id' => 'nullable|exists:siswa,id',
                'tanggal_tagihan' => 'required|date',
                'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
                'keterangan' => 'nullable|string|max:500',
                'status' => 'required|in:baru,angsur,lunas',
                'tahun_ajaran_ids' => 'nullable|array',
                'tahun_ajaran_ids.*' => 'exists:tahun_ajaran,id',
                'kelas_ids' => 'nullable|array',
                'kelas_ids.*' => 'exists:kelas,id',
                'jenis_biaya_ids' => 'required|array|min:1',
                'jenis_biaya_ids.*' => 'exists:jenis_biayas,id',
            ]);

            // Custom validation: ensure at least one criteria is selected
            if (!$request->siswa_id && !$request->tahun_ajaran_ids && !$request->kelas_ids) {
                return redirect()->back()
                    ->withInput()
                    ->with('warning', 'Pilih minimal salah satu: Siswa spesifik, Tahun Ajaran, atau Kelas untuk membuat tagihan.');
            }

            $createdCount = 0;

            // Debug: Log request data
            Log::info('Tagihan creation request:', [
                'siswa_id' => $request->siswa_id,
                'tahun_ajaran_ids' => $request->tahun_ajaran_ids,
                'kelas_ids' => $request->kelas_ids,
                'jenis_biaya_ids' => $request->jenis_biaya_ids,
                'lembaga_id' => $lembaga_id
            ]);

            // If siswa_id is provided, create single tagihan
            if ($request->siswa_id) {
                $tagihan = $this->createTagihan($request, $request->siswa_id);
                $this->createTagihanDetailsFromCheckboxes($tagihan, $request->jenis_biaya_ids);
                $createdCount = 1;
            } 
            // If tahun_ajaran_ids and/or kelas_ids are provided, create bulk tagihan
            elseif ($request->tahun_ajaran_ids || $request->kelas_ids) {
                // Start with base query for siswa in this lembaga
                $siswaQuery = Siswa::where('lembaga_id', $lembaga_id);

                // Filter by kelas if selected (direct kelas_id filter)
                if ($request->kelas_ids) {
                    $siswaQuery->whereIn('kelas_id', $request->kelas_ids);
                }

                // Filter by tahun ajaran if selected (through kelas relation)
                if ($request->tahun_ajaran_ids && !$request->kelas_ids) {
                    // Only filter by tahun ajaran if no specific kelas selected
                    $siswaQuery->whereHas('kelasRelation', function ($query) use ($request) {
                        $query->whereIn('tahun_ajaran_id', $request->tahun_ajaran_ids);
                    });
                }

                $siswaList = $siswaQuery->get();
                
                // Debug: Log siswa count and query details
                Log::info('Siswa search details:', [
                    'base_count' => Siswa::where('lembaga_id', $lembaga_id)->count(),
                    'with_kelas_filter' => $request->kelas_ids ? Siswa::where('lembaga_id', $lembaga_id)->whereIn('kelas_id', $request->kelas_ids)->count() : 'not_applied',
                    'final_count' => $siswaList->count(),
                    'kelas_ids' => $request->kelas_ids,
                    'tahun_ajaran_ids' => $request->tahun_ajaran_ids
                ]);

                if ($siswaList->count() == 0) {
                    $errorMessage = 'Tidak ada siswa yang ditemukan berdasarkan kriteria yang dipilih. ';
                    
                    // Provide more specific error information
                    if ($request->kelas_ids) {
                        $kelasNames = \App\Models\Kelas::whereIn('id', $request->kelas_ids)->pluck('nama')->toArray();
                        $errorMessage .= 'Kelas yang dipilih: ' . implode(', ', $kelasNames) . '. ';
                    }
                    
                    if ($request->tahun_ajaran_ids) {
                        $tahunNames = \App\Models\TahunAjaran::whereIn('id', $request->tahun_ajaran_ids)->pluck('nama')->toArray();
                        $errorMessage .= 'Tahun ajaran yang dipilih: ' . implode(', ', $tahunNames) . '. ';
                    }
                    
                    $totalSiswa = Siswa::where('lembaga_id', $lembaga_id)->count();
                    $errorMessage .= "Total siswa di lembaga: {$totalSiswa}.";
                    
                    return redirect()->back()
                        ->withInput()
                        ->with('warning', $errorMessage);
                }

                foreach ($siswaList as $siswa) {
                    $tagihan = $this->createTagihan($request, $siswa->id);
                    $this->createTagihanDetailsFromCheckboxes($tagihan, $request->jenis_biaya_ids);
                    $createdCount++;
                }
            }
            else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Silakan pilih siswa individual atau kriteria untuk pembuatan tagihan masal (tahun ajaran/kelas).');
            }

            $message = $createdCount == 1 ? 
                'Tagihan berhasil dibuat.' : 
                "Berhasil membuat {$createdCount} tagihan.";

            return redirect()->route('lembaga.financial.tagihan.index', $lembaga_id)
                ->with('success', $message);
                
        } catch (\Exception $e) {
            Log::error('Error creating tagihan: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat tagihan: ' . $e->getMessage());
        }
    }

    private function createTagihan($request, $siswa_id)
    {
        return Tagihan::create([
            'siswa_id' => $siswa_id,
            'user_id' => auth()->id(),
            'tanggal_tagihan' => $request->tanggal_tagihan,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
            'angkatan' => null, // Will be handled differently for bulk
            'kelas' => null, // Will be handled differently for bulk
        ]);
    }

    private function createTagihanDetailsFromCheckboxes($tagihan, $jenisBiayaIds)
    {
        foreach ($jenisBiayaIds as $jenisBiayaId) {
            $jenisBiaya = JenisBiaya::find($jenisBiayaId);
            
            TagihanDetail::create([
                'tagihan_id' => $tagihan->id,
                'keterangan' => $jenisBiaya->nama,
                'jumlah' => $jenisBiaya->nominal, // Use the default nominal from jenis biaya
            ]);
        }
    }

    private function createTagihanDetails($tagihan, $biayaArray)
    {
        foreach ($biayaArray as $biaya) {
            $jenisBiaya = JenisBiaya::find($biaya['jenis_biaya_id']);
            
            TagihanDetail::create([
                'tagihan_id' => $tagihan->id,
                'keterangan' => $jenisBiaya->nama,
                'jumlah' => $biaya['jumlah'],
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($lembaga_id, $id)
    {
        $lembaga = Lembaga::findOrFail($lembaga_id);
        $tagihan = Tagihan::with(['siswa.kelasRelation', 'tagihanDetails', 'pembayaran'])
            ->findOrFail($id);

        return view('lembaga.financial.tagihan.show', compact('lembaga', 'tagihan'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($lembaga_id, $id)
    {
        $lembaga = Lembaga::findOrFail($lembaga_id);
        $tagihan = Tagihan::with(['siswa.kelasRelation', 'tagihanDetails'])->findOrFail($id);
        
        // Get siswa for this lembaga
        $siswa = Siswa::whereHas('kelasRelation', function ($query) use ($lembaga_id) {
            $query->where('lembaga_id', $lembaga_id);
        })->with('kelas')->get();
        
        // Get tahun ajaran
        $tahunAjaran = \App\Models\TahunAjaran::orderBy('tanggal_mulai', 'desc')->get();
        
        // Get kelas for this lembaga
        $kelas = \App\Models\Kelas::where('lembaga_id', $lembaga_id)
            ->with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();
        
        // Get jenis biaya for this lembaga
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembaga_id)
            ->where('status', 1) // Use integer 1 for aktif
            ->get();

        return view('lembaga.financial.tagihan.edit', compact('lembaga', 'tagihan', 'siswa', 'tahunAjaran', 'kelas', 'jenisBiaya'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $lembaga_id, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal_tagihan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_tagihan',
            'keterangan' => 'nullable|string|max:500',
            'status' => 'required|in:baru,angsur,lunas',
            'jenis_biaya_ids' => 'required|array|min:1',
            'jenis_biaya_ids.*' => 'exists:jenis_biayas,id',
        ]);

        $tagihan = Tagihan::findOrFail($id);
        
        // Update tagihan
        $tagihan->update([
            'siswa_id' => $request->siswa_id,
            'tanggal_tagihan' => $request->tanggal_tagihan,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
            'angkatan' => null,
            'kelas' => null,
        ]);

        // Delete existing details and recreate
        $tagihan->tagihanDetails()->delete();
        
        $this->createTagihanDetailsFromCheckboxes($tagihan, $request->jenis_biaya_ids);

        return redirect()->route('lembaga.financial.tagihan.index', $lembaga_id)
            ->with('success', 'Tagihan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($lembaga_id, $id)
    {
        $tagihan = Tagihan::findOrFail($id);
        
        // Delete related details first
        $tagihan->tagihanDetails()->delete();
        
        // Delete tagihan
        $tagihan->delete();

        return redirect()->route('lembaga.financial.tagihan.index', $lembaga_id)
            ->with('success', 'Tagihan berhasil dihapus.');
    }
}
