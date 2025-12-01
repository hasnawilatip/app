<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\MutasiMasuk;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MutasiMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $mutasiMasuk = MutasiMasuk::with(['siswa', 'kelasTujuan', 'verifiedBy'])
            ->where('lembaga_id', $lembagaId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('lembaga.records.mutasi-masuk.index', compact('lembaga', 'mutasiMasuk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Filter kelas berdasarkan jenjang lembaga dengan lebih ketat
        $kelasList = collect();
        
        if (stripos($lembaga->nama, 'MI') !== false || stripos($lembaga->nama, 'Madrasah Ibtidaiyah') !== false) {
            // MI: hanya kelas 1-6
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^[1-6][A-Z]$') // Hanya format 1A, 1B, 2A, dst
                ->whereIn('tingkat', [1, 2, 3, 4, 5, 6])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } elseif (stripos($lembaga->nama, 'MTs') !== false || stripos($lembaga->nama, 'Madrasah Tsanawiyah') !== false) {
            // MTs: hanya kelas 7-9
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^[7-9][A-Z]$') // Hanya format 7A, 7B, 8A, dst
                ->whereIn('tingkat', [7, 8, 9])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } elseif (stripos($lembaga->nama, 'MA') !== false || stripos($lembaga->nama, 'Madrasah Aliyah') !== false) {
            // MA: hanya kelas 10-12
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^1[0-2][A-Z]$') // Hanya format 10A, 11A, 12A, dst
                ->whereIn('tingkat', [10, 11, 12])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } else {
            // Default: tampilkan semua kelas non-kosong
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', '!=', '')
                ->whereNotNull('nama_kelas')
                ->orderBy('nama_kelas')
                ->get();
        }
            
        return view('lembaga.records.mutasi-masuk.create', compact('lembaga', 'kelasList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:mutasi_masuk,nisn',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'sekolah_asal' => 'required|string|max:255',
            'alamat_sekolah_asal' => 'required|string',
            'tanggal_mutasi' => 'required|date',
            'kelas_tujuan_id' => 'required|exists:kelas,id',
            'alasan_mutasi' => 'required|string',
            'catatan' => 'nullable|string',
            'surat_mutasi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'rapor_terakhir' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();
            
            // Generate NIS otomatis
            $nisGenerated = MutasiMasuk::generateNIS($lembagaId, $validated['kelas_tujuan_id']);
            
            // Handle file uploads
            $suratMutasiPath = null;
            $raporTerakhirPath = null;
            
            if ($request->hasFile('surat_mutasi')) {
                $suratMutasiPath = $request->file('surat_mutasi')->store('mutasi-masuk/surat', 'public');
            }
            
            if ($request->hasFile('rapor_terakhir')) {
                $raporTerakhirPath = $request->file('rapor_terakhir')->store('mutasi-masuk/rapor', 'public');
            }
            
            // Buat record mutasi masuk
            $mutasiMasuk = MutasiMasuk::create([
                'lembaga_id' => $lembagaId,
                'nama_siswa' => $validated['nama_siswa'],
                'nisn' => $validated['nisn'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'agama' => $validated['agama'],
                'sekolah_asal' => $validated['sekolah_asal'],
                'alamat_sekolah_asal' => $validated['alamat_sekolah_asal'],
                'tanggal_mutasi' => $validated['tanggal_mutasi'],
                'kelas_tujuan_id' => $validated['kelas_tujuan_id'],
                'nis_baru' => $nisGenerated,
                'surat_mutasi' => $suratMutasiPath,
                'rapor_terakhir' => $raporTerakhirPath,
                'alasan_mutasi' => $validated['alasan_mutasi'],
                'catatan' => $validated['catatan'],
                'status_mutasi' => 'menunggu_verifikasi',
            ]);
            
            // Jika auto-approve (bisa disesuaikan dengan business logic)
            if ($request->has('auto_approve') && $request->auto_approve) {
                $mutasiMasuk->status_mutasi = 'diterima';
                $mutasiMasuk->tanggal_verifikasi = now();
                $mutasiMasuk->verified_by = Auth::id();
                $mutasiMasuk->save();
                
                // Process auto entry (akan membuat Siswa dan BukuInduk otomatis)
                $siswa = $mutasiMasuk->processAutoEntry();
                
                $message = "Data mutasi masuk berhasil disimpan dan siswa otomatis ditambahkan ke sistem dengan NIS: {$nisGenerated}";
                
                Log::info("Auto-approved mutasi masuk for {$validated['nama_siswa']} with NIS: {$nisGenerated}");
            } else {
                $message = "Data mutasi masuk berhasil disimpan dengan NIS yang telah digenerate: {$nisGenerated}. Menunggu verifikasi.";
            }
            
            DB::commit();
            
            return redirect()->route('lembaga.records.mutasi-masuk.index', $lembagaId)
                            ->with('success', $message);
                            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing mutasi masuk: ' . $e->getMessage());
            
            return back()->withInput()
                        ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $mutasiMasuk = MutasiMasuk::with(['siswa', 'kelasTujuan', 'verifiedBy'])
            ->where('lembaga_id', $lembagaId)
            ->findOrFail($id);
            
        return view('lembaga.records.mutasi-masuk.show', compact('lembaga', 'mutasiMasuk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $mutasiMasuk = MutasiMasuk::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        // Filter kelas berdasarkan jenjang lembaga dengan lebih ketat
        $kelasList = collect();
        
        if (stripos($lembaga->nama, 'MI') !== false || stripos($lembaga->nama, 'Madrasah Ibtidaiyah') !== false) {
            // MI: hanya kelas 1-6
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^[1-6][A-Z]$') // Hanya format 1A, 1B, 2A, dst
                ->whereIn('tingkat', [1, 2, 3, 4, 5, 6])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } elseif (stripos($lembaga->nama, 'MTs') !== false || stripos($lembaga->nama, 'Madrasah Tsanawiyah') !== false) {
            // MTs: hanya kelas 7-9
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^[7-9][A-Z]$') // Hanya format 7A, 7B, 8A, dst
                ->whereIn('tingkat', [7, 8, 9])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } elseif (stripos($lembaga->nama, 'MA') !== false || stripos($lembaga->nama, 'Madrasah Aliyah') !== false) {
            // MA: hanya kelas 10-12
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', 'REGEXP', '^1[0-2][A-Z]$') // Hanya format 10A, 11A, 12A, dst
                ->whereIn('tingkat', [10, 11, 12])
                ->where('nama_kelas', '!=', '')
                ->orderBy('nama_kelas')
                ->get();
        } else {
            // Default: tampilkan semua kelas non-kosong
            $kelasList = Kelas::where('lembaga_id', $lembagaId)
                ->where('nama_kelas', '!=', '')
                ->whereNotNull('nama_kelas')
                ->orderBy('nama_kelas')
                ->get();
        }
            
        return view('lembaga.records.mutasi-masuk.edit', compact('lembaga', 'mutasiMasuk', 'kelasList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mutasiMasuk = MutasiMasuk::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:mutasi_masuk,nisn,' . $id,
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'sekolah_asal' => 'required|string|max:255',
            'alamat_sekolah_asal' => 'required|string',
            'tanggal_mutasi' => 'required|date',
            'kelas_tujuan_id' => 'required|exists:kelas,id',
            'alasan_mutasi' => 'required|string',
            'catatan' => 'nullable|string',
            'status_mutasi' => 'required|in:menunggu_verifikasi,diterima,ditolak',
            'surat_mutasi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'rapor_terakhir' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();
            
            $oldStatus = $mutasiMasuk->status_mutasi;
            
            // Handle file uploads
            if ($request->hasFile('surat_mutasi')) {
                // Delete old file
                if ($mutasiMasuk->surat_mutasi) {
                    Storage::disk('public')->delete($mutasiMasuk->surat_mutasi);
                }
                $validated['surat_mutasi'] = $request->file('surat_mutasi')->store('mutasi-masuk/surat', 'public');
            }
            
            if ($request->hasFile('rapor_terakhir')) {
                // Delete old file
                if ($mutasiMasuk->rapor_terakhir) {
                    Storage::disk('public')->delete($mutasiMasuk->rapor_terakhir);
                }
                $validated['rapor_terakhir'] = $request->file('rapor_terakhir')->store('mutasi-masuk/rapor', 'public');
            }
            
            // Handle status change untuk verifikasi
            if ($validated['status_mutasi'] === 'diterima' && $oldStatus !== 'diterima') {
                $validated['tanggal_verifikasi'] = now();
                $validated['verified_by'] = Auth::id();
            }
            
            $mutasiMasuk->update($validated);
            
            // Auto-process jika status berubah menjadi diterima
            if ($validated['status_mutasi'] === 'diterima' && $oldStatus !== 'diterima' && !$mutasiMasuk->siswa_id) {
                $siswa = $mutasiMasuk->processAutoEntry();
                $message = "Data mutasi masuk berhasil diperbarui dan siswa otomatis ditambahkan ke sistem dengan NIS: {$mutasiMasuk->nis_baru}";
            } else {
                $message = "Data mutasi masuk berhasil diperbarui";
            }
            
            DB::commit();
            
            return redirect()->route('lembaga.records.mutasi-masuk.index', $lembagaId)
                            ->with('success', $message);
                            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating mutasi masuk: ' . $e->getMessage());
            
            return back()->withInput()
                        ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        try {
            $mutasiMasuk = MutasiMasuk::where('lembaga_id', $lembagaId)->findOrFail($id);
            
            // Delete associated files
            if ($mutasiMasuk->surat_mutasi) {
                Storage::disk('public')->delete($mutasiMasuk->surat_mutasi);
            }
            if ($mutasiMasuk->rapor_terakhir) {
                Storage::disk('public')->delete($mutasiMasuk->rapor_terakhir);
            }
            
            $mutasiMasuk->delete();
            
            return redirect()->route('lembaga.records.mutasi-masuk.index', $lembagaId)
                            ->with('success', 'Data mutasi masuk berhasil dihapus');
                            
        } catch (\Exception $e) {
            Log::error('Error deleting mutasi masuk: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Verifikasi mutasi masuk secara manual
     */
    public function verify(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'catatan_verifikasi' => 'nullable|string'
        ]);
        
        try {
            DB::beginTransaction();
            
            $mutasiMasuk = MutasiMasuk::where('lembaga_id', $lembagaId)->findOrFail($id);
            
            $mutasiMasuk->update([
                'status_mutasi' => $validated['status'],
                'tanggal_verifikasi' => now(),
                'verified_by' => Auth::id(),
                'catatan' => $validated['catatan_verifikasi'] ?? $mutasiMasuk->catatan
            ]);
            
            if ($validated['status'] === 'diterima' && !$mutasiMasuk->siswa_id) {
                $siswa = $mutasiMasuk->processAutoEntry();
                $message = "Mutasi masuk telah disetujui dan siswa otomatis ditambahkan ke sistem dengan NIS: {$mutasiMasuk->nis_baru}";
            } else {
                $message = $validated['status'] === 'diterima' ? 'Mutasi masuk telah disetujui' : 'Mutasi masuk telah ditolak';
            }
            
            DB::commit();
            
            return redirect()->route('lembaga.records.mutasi-masuk.show', [$lembagaId, $id])
                            ->with('success', $message);
                            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error verifying mutasi masuk: ' . $e->getMessage());
            
            return back()->with('error', 'Terjadi kesalahan saat verifikasi: ' . $e->getMessage());
        }
    }
}
