<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\MutasiKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MutasiKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $mutasiKeluar = MutasiKeluar::with(['siswa', 'lembaga'])
            ->where('lembaga_id', $lembagaId)
            ->latest()
            ->paginate(10);
        
        return view('lembaga.records.mutasi-keluar.index', compact('lembaga', 'mutasiKeluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get active siswa for the lembaga
        $siswaList = Siswa::with('kelas')
            ->where('lembaga_id', $lembagaId)
            ->where('status_aktif', true)
            ->orderBy('nama')
            ->get();
        
        return view('lembaga.records.mutasi-keluar.create', compact('lembaga', 'siswaList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $lembagaId)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'sekolah_tujuan' => 'required|string|max:255',
            'tanggal_mutasi' => 'required|date',
            'alasan_mutasi' => 'required|string',
            'alamat_sekolah_tujuan' => 'nullable|string|max:500',
            'kelas_tujuan' => 'nullable|string|max:50',
            'detail_alasan' => 'nullable|string|max:1000',
            'nomor_surat_mutasi' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:1000',
            'surat_permohonan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_penerimaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'auto_process' => 'nullable|boolean'
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);
        
        // Verify siswa belongs to this lembaga
        if ($siswa->lembaga_id != $lembagaId) {
            return back()->withErrors(['siswa_id' => 'Siswa tidak ditemukan di lembaga ini.']);
        }

        $data = $request->except(['surat_permohonan', 'surat_penerimaan', 'auto_process']);
        $data['lembaga_id'] = $lembagaId;
        $data['status_mutasi'] = 'pending';

        // Handle file uploads
        if ($request->hasFile('surat_permohonan')) {
            $data['surat_permohonan'] = $request->file('surat_permohonan')->store('mutasi-keluar/surat-permohonan', 'public');
        }

        if ($request->hasFile('surat_penerimaan')) {
            $data['surat_penerimaan'] = $request->file('surat_penerimaan')->store('mutasi-keluar/surat-penerimaan', 'public');
        }

        $mutasiKeluar = MutasiKeluar::create($data);

        // Auto process if requested
        if ($request->auto_process) {
            $mutasiKeluar->update([
                'status_mutasi' => 'approved',
                'tanggal_verifikasi' => now(),
                'verified_by' => Auth::id(),
                'auto_processed' => true,
            ]);

            // Update siswa status to non-aktif
            $siswa->update([
                'status_aktif' => false,
                'kelas_id' => null, // Remove from class
                'tanggal_keluar' => $request->tanggal_mutasi
            ]);

            return redirect()->route('lembaga.records.mutasi-keluar.index', $lembagaId)
                ->with('success', 'Mutasi keluar berhasil diproses. Siswa telah dinonaktifkan.');
        }

        return redirect()->route('lembaga.records.mutasi-keluar.index', $lembagaId)
            ->with('success', 'Data mutasi keluar berhasil ditambahkan dan menunggu verifikasi.');
    }

    /**
     * Display the specified resource.
     */
    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mutasiKeluar = MutasiKeluar::with(['siswa', 'verifiedBy'])
            ->where('lembaga_id', $lembagaId)
            ->findOrFail($id);
        
        return view('lembaga.records.mutasi-keluar.show', compact('lembaga', 'mutasiKeluar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $mutasiKeluar = MutasiKeluar::with('siswa')
            ->where('lembaga_id', $lembagaId)
            ->findOrFail($id);
            
        // Only allow editing if status is pending
        if ($mutasiKeluar->status_mutasi !== 'pending') {
            return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
                ->with('error', 'Mutasi keluar yang sudah diverifikasi tidak dapat diedit.');
        }
        
        return view('lembaga.records.mutasi-keluar.edit', compact('lembaga', 'mutasiKeluar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $mutasiKeluar = MutasiKeluar::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        // Only allow updating if status is pending
        if ($mutasiKeluar->status_mutasi !== 'pending') {
            return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
                ->with('error', 'Mutasi keluar yang sudah diverifikasi tidak dapat diedit.');
        }

        $request->validate([
            'sekolah_tujuan' => 'required|string|max:255',
            'tanggal_mutasi' => 'required|date',
            'alasan_mutasi' => 'required|string',
            'alamat_sekolah_tujuan' => 'nullable|string|max:500',
            'kelas_tujuan' => 'nullable|string|max:50',
            'detail_alasan' => 'nullable|string|max:1000',
            'nomor_surat_mutasi' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:1000',
            'surat_permohonan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_penerimaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['surat_permohonan', 'surat_penerimaan']);

        // Handle file uploads
        if ($request->hasFile('surat_permohonan')) {
            // Delete old file if exists
            if ($mutasiKeluar->surat_permohonan) {
                Storage::disk('public')->delete($mutasiKeluar->surat_permohonan);
            }
            $data['surat_permohonan'] = $request->file('surat_permohonan')->store('mutasi-keluar/surat-permohonan', 'public');
        }

        if ($request->hasFile('surat_penerimaan')) {
            // Delete old file if exists
            if ($mutasiKeluar->surat_penerimaan) {
                Storage::disk('public')->delete($mutasiKeluar->surat_penerimaan);
            }
            $data['surat_penerimaan'] = $request->file('surat_penerimaan')->store('mutasi-keluar/surat-penerimaan', 'public');
        }

        $mutasiKeluar->update($data);

        return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
            ->with('success', 'Data mutasi keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($lembagaId, $id)
    {
        $mutasiKeluar = MutasiKeluar::where('lembaga_id', $lembagaId)->findOrFail($id);
        
        // Only allow deletion if status is pending
        if ($mutasiKeluar->status_mutasi !== 'pending') {
            return redirect()->route('lembaga.records.mutasi-keluar.index', $lembagaId)
                ->with('error', 'Mutasi keluar yang sudah diverifikasi tidak dapat dihapus.');
        }

        // Delete associated files
        if ($mutasiKeluar->surat_permohonan) {
            Storage::disk('public')->delete($mutasiKeluar->surat_permohonan);
        }
        if ($mutasiKeluar->surat_penerimaan) {
            Storage::disk('public')->delete($mutasiKeluar->surat_penerimaan);
        }

        $mutasiKeluar->delete();

        return redirect()->route('lembaga.records.mutasi-keluar.index', $lembagaId)
            ->with('success', 'Data mutasi keluar berhasil dihapus.');
    }

    /**
     * Approve mutasi keluar
     */
    public function approve($lembagaId, $id)
    {
        $mutasiKeluar = MutasiKeluar::with('siswa')
            ->where('lembaga_id', $lembagaId)
            ->findOrFail($id);
            
        if ($mutasiKeluar->status_mutasi !== 'pending') {
            return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
                ->with('error', 'Mutasi keluar sudah diverifikasi sebelumnya.');
        }

        $mutasiKeluar->update([
            'status_mutasi' => 'approved',
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
        ]);

        // Update siswa status to non-aktif
        $mutasiKeluar->siswa->update([
            'status_aktif' => false,
            'kelas_id' => null,
            'tanggal_keluar' => $mutasiKeluar->tanggal_mutasi
        ]);

        return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
            ->with('success', 'Mutasi keluar berhasil disetujui. Siswa telah dinonaktifkan.');
    }

    /**
     * Reject mutasi keluar
     */
    public function reject($lembagaId, $id)
    {
        $mutasiKeluar = MutasiKeluar::where('lembaga_id', $lembagaId)->findOrFail($id);
            
        if ($mutasiKeluar->status_mutasi !== 'pending') {
            return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
                ->with('error', 'Mutasi keluar sudah diverifikasi sebelumnya.');
        }

        $mutasiKeluar->update([
            'status_mutasi' => 'rejected',
            'tanggal_verifikasi' => now(),
            'verified_by' => Auth::id(),
        ]);

        return redirect()->route('lembaga.records.mutasi-keluar.show', [$lembagaId, $id])
            ->with('success', 'Mutasi keluar telah ditolak.');
    }
}
