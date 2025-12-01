<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\UjianOnline;
use App\Models\Kelas;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UjianOnlineController extends Controller
{
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnlines = UjianOnline::where('lembaga_id', $lembagaId)
            ->with('lembaga')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('lembaga.ujian-online.index', compact('lembaga', 'ujianOnlines'));
    }

    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $kelasList = Kelas::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->get();

        return view('lembaga.ujian-online.create', compact('lembaga', 'kelasList'));
    }

    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'durasi_menit' => 'required|integer|min:1',
            'total_soal' => 'required|integer|min:1',
            'nilai_minimum' => 'nullable|numeric|min:0|max:100',
            'kelas_yang_diizinkan' => 'nullable|array',
            'kelas_yang_diizinkan.*' => 'exists:kelas,id',
            'acak_soal' => 'boolean',
            'tampilkan_hasil_langsung' => 'boolean',
            'instruksi' => 'nullable|string'
        ]);

        $ujianOnline = UjianOnline::create([
            'lembaga_id' => $lembagaId,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'durasi_menit' => $request->durasi_menit,
            'total_soal' => $request->total_soal,
            'nilai_minimum' => $request->nilai_minimum ?? 0,
            'kelas_yang_diizinkan' => $request->kelas_yang_diizinkan,
            'acak_soal' => $request->has('acak_soal'),
            'tampilkan_hasil_langsung' => $request->has('tampilkan_hasil_langsung'),
            'instruksi' => $request->instruksi,
            'status' => 'draft'
        ]);

        return redirect()->route('lembaga.ujian-online.index', ['lembaga' => $lembagaId])
            ->with('success', 'Ujian online berhasil dibuat.');
    }

    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);

        // Get kelas names untuk kelas yang diizinkan
        $kelasNames = [];
        if ($ujianOnline->kelas_yang_diizinkan && count($ujianOnline->kelas_yang_diizinkan) > 0) {
            $kelasNames = Kelas::whereIn('id', $ujianOnline->kelas_yang_diizinkan)
                ->where('lembaga_id', $lembagaId)
                ->get(['id', 'nama_kelas', 'tingkat_kelas', 'jurusan_id'])
                ->mapWithKeys(function ($kelas) {
                    $namaKelas = $kelas->nama_kelas ?? 'Kelas ' . $kelas->id;
                    if ($kelas->tingkat_kelas) {
                        $namaKelas .= ' (Tingkat ' . $kelas->tingkat_kelas . ')';
                    }
                    return [$kelas->id => $namaKelas];
                })
                ->toArray();
        }

        return view('lembaga.ujian-online.show', compact('lembaga', 'ujianOnline', 'kelasNames'));
    }

    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);
        
        $kelasList = Kelas::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->get();

        return view('lembaga.ujian-online.edit', compact('lembaga', 'ujianOnline', 'kelasList'));
    }

    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'durasi_menit' => 'required|integer|min:1',
            'total_soal' => 'required|integer|min:1',
            'nilai_minimum' => 'nullable|numeric|min:0|max:100',
            'kelas_yang_diizinkan' => 'nullable|array',
            'kelas_yang_diizinkan.*' => 'exists:kelas,id',
            'acak_soal' => 'boolean',
            'tampilkan_hasil_langsung' => 'boolean',
            'instruksi' => 'nullable|string',
            'status' => 'nullable|string|in:draft,published,archived'
        ]);

        // Determine status based on action
        $status = $request->status;
        if ($request->action === 'save_and_publish') {
            $status = 'published';
        }

        $ujianOnline->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'durasi_menit' => $request->durasi_menit,
            'total_soal' => $request->total_soal,
            'nilai_minimum' => $request->nilai_minimum ?? 0,
            'kelas_yang_diizinkan' => $request->kelas_yang_diizinkan,
            'acak_soal' => $request->has('acak_soal'),
            'tampilkan_hasil_langsung' => $request->has('tampilkan_hasil_langsung'),
            'instruksi' => $request->instruksi,
            'status' => $status
        ]);

        $message = 'Ujian online berhasil diperbarui.';
        if ($request->action === 'save_and_publish') {
            $message = 'Ujian online berhasil diperbarui dan dipublish.';
        }

        return redirect()->route('lembaga.ujian-online.index', ['lembaga' => $lembagaId])
            ->with('success', $message);
    }

    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);
        
        $ujianOnline->delete();

        return redirect()->route('lembaga.ujian-online.index', ['lembaga' => $lembagaId])
            ->with('success', 'Ujian online berhasil dihapus.');
    }

    public function activate($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);
        
        $ujianOnline->update(['status' => 'aktif']);

        return redirect()->route('lembaga.ujian-online.index', ['lembaga' => $lembagaId])
            ->with('success', 'Ujian online berhasil diaktifkan.');
    }

    public function deactivate($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $ujianOnline = UjianOnline::where('lembaga_id', $lembagaId)
            ->findOrFail($id);
        
        $ujianOnline->update(['status' => 'selesai']);

        return redirect()->route('lembaga.ujian-online.index', ['lembaga' => $lembagaId])
            ->with('success', 'Ujian online berhasil dinonaktifkan.');
    }
}
