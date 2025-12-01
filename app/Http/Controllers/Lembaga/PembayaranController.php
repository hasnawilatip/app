<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Lembaga $lembaga, Request $request)
    {
        $query = Pembayaran::whereHas('tagihan', function($query) use ($lembaga) {
            $query->whereHas('siswa', function($q) use ($lembaga) {
                $q->where('lembaga_id', $lembaga->id);
            });
        })
        ->with(['tagihan.siswa.kelasRelation', 'user']);

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tagihan.siswa', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        $pembayarans = $query->latest()->paginate(20)->withQueryString();

        // Handle export requests
        if ($request->has('export')) {
            if ($request->export === 'excel') {
                return $this->exportExcel($lembaga, $pembayarans);
            } elseif ($request->export === 'pdf') {
                return $this->exportPdf($lembaga, $pembayarans);
            }
        }

        return view('lembaga.financial.pembayaran.index', compact('lembaga', 'pembayarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'tagihan_id' => 'required|exists:tagihans,id',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required|in:tunai,transfer,kartu_kredit,kartu_debit,ewallet',
            'jumlah_bayar' => 'required|numeric|min:0',
            'status' => 'required|in:menunggu,berhasil,gagal',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120' // 5MB
        ]);

        $tagihan = Tagihan::with(['siswa', 'tagihanDetails', 'pembayaran'])->findOrFail($request->tagihan_id);
        
        // Validate tagihan belongs to this lembaga
        if ($tagihan->siswa->lembaga_id != $lembaga->id) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan atau tidak memiliki akses.');
        }

        // Calculate remaining payment
        $totalTagihan = $tagihan->tagihanDetails->sum('jumlah');
        $totalPembayaran = $tagihan->pembayaran->where('status', 'berhasil')->sum('jumlah_bayar');
        $sisaPembayaran = $totalTagihan - $totalPembayaran;

        // Validate payment amount
        if ($request->jumlah_bayar > $sisaPembayaran) {
            return redirect()->back()->with('error', 'Jumlah pembayaran melebihi sisa tagihan.');
        }

        // Handle file upload
        $buktiBayarPath = null;
        if ($request->hasFile('bukti_bayar')) {
            $buktiBayarPath = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        // Create pembayaran
        $pembayaran = Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'wali_id' => $tagihan->siswa->id, // Using siswa_id as wali_id for now
            'tanggal_bayar' => $request->tanggal_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar' => $request->jumlah_bayar,
            'status' => $request->status,
            'bukti_bayar' => $buktiBayarPath,
            'user_id' => auth()->id()
        ]);

        // Update tagihan status
        $newTotalPembayaran = $totalPembayaran + $request->jumlah_bayar;
        if ($newTotalPembayaran >= $totalTagihan) {
            $tagihan->update(['status' => 'lunas']);
        } elseif ($newTotalPembayaran > 0) {
            $tagihan->update(['status' => 'angsur']);
        }

        // Generate kwitansi URL
        $kwitansiUrl = route('lembaga.financial.pembayaran.kwitansi', [
            'lembaga' => $lembaga->id,
            'pembayaran' => $pembayaran->id
        ]);

        return redirect()->route('lembaga.financial.tagihan.show', [$lembaga->id, $tagihan->id])
            ->with('success', 'Pembayaran berhasil disimpan!')
            ->with('kwitansi_url', $kwitansiUrl);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lembaga $lembaga, Pembayaran $pembayaran)
    {
        // Validate pembayaran belongs to this lembaga
        if ($pembayaran->tagihan->siswa->lembaga_id != $lembaga->id) {
            abort(404);
        }

        $pembayaran->load([
            'tagihan.siswa.kelas', 
            'tagihan.tagihanDetails', 
            'tagihan.pembayaran' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'user',
            'confirmedBy'
        ]);
        
        return view('lembaga.financial.pembayaran.show', compact('lembaga', 'pembayaran'));
    }

    /**
     * Generate kwitansi (receipt)
     */
    public function kwitansi(Lembaga $lembaga, Pembayaran $pembayaran)
    {
        // Validate pembayaran belongs to this lembaga
        if ($pembayaran->tagihan->siswa->lembaga_id != $lembaga->id) {
            abort(404);
        }

        $pembayaran->load(['tagihan.siswa.kelas', 'tagihan.tagihanDetails', 'user']);
        
        return view('lembaga.financial.pembayaran.kwitansi', compact('lembaga', 'pembayaran'));
    }

    /**
     * Update payment status
     */
    public function updateStatus(Request $request, Lembaga $lembaga, Pembayaran $pembayaran)
    {
        $request->validate([
            'status' => 'required|in:berhasil,gagal'
        ]);

        // Validate pembayaran belongs to this lembaga
        if ($pembayaran->tagihan->siswa->lembaga_id != $lembaga->id) {
            abort(404);
        }

        // Only allow status update for pending payments
        if ($pembayaran->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Status pembayaran tidak dapat diubah.');
        }

        $pembayaran->update([
            'status' => $request->status,
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now()
        ]);

        // Update tagihan status if payment is successful
        if ($request->status === 'berhasil') {
            $this->updateTagihanStatus($pembayaran->tagihan);
        }

        $statusText = $request->status === 'berhasil' ? 'dikonfirmasi' : 'ditolak';
        return redirect()->back()->with('success', "Pembayaran berhasil {$statusText}.");
    }

    /**
     * Export pembayaran to Excel
     */
    private function exportExcel(Lembaga $lembaga, $pembayarans)
    {
        // TODO: Implement Excel export using Laravel Excel
        return redirect()->back()->with('info', 'Fitur export Excel akan segera tersedia.');
    }

    /**
     * Export pembayaran to PDF
     */
    private function exportPdf(Lembaga $lembaga, $pembayarans)
    {
        // TODO: Implement PDF export using DomPDF or similar
        return redirect()->back()->with('info', 'Fitur export PDF akan segera tersedia.');
    }

    /**
     * Update tagihan status based on payments
     */
    private function updateTagihanStatus(Tagihan $tagihan)
    {
        $totalTagihan = $tagihan->tagihanDetails->sum('jumlah');
        $totalDibayar = $tagihan->pembayaran()
            ->where('status', 'berhasil')
            ->sum('jumlah_bayar');

        if ($totalDibayar >= $totalTagihan) {
            $tagihan->update(['status' => 'lunas']);
        } elseif ($totalDibayar > 0) {
            $tagihan->update(['status' => 'angsur']);
        } else {
            $tagihan->update(['status' => 'baru']);
        }
    }
}
