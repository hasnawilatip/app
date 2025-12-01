<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurusanController extends Controller
{
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jurusans = Jurusan::where('lembaga_id', $lembagaId)
                           ->with(['siswa', 'kelas'])
                           ->withCount(['siswa', 'kelas', 'mataPelajaran'])
                           ->paginate(9);

        return view('lembaga.jurusan.index', compact('lembaga', 'jurusans'));
    }

    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        return view('lembaga.jurusan.create', compact('lembaga'));
    }

    public function store(Request $request, $lembagaId)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'kode_jurusan' => 'required|string|max:50|unique:jurusan,kode_jurusan',
            'deskripsi' => 'nullable|string',
            'kapasitas_maksimal' => 'required|integer|min:1',
            'kompetensi_keahlian' => 'nullable|string|max:255',
        ]);

        $lembaga = Lembaga::findOrFail($lembagaId);

        Jurusan::create([
            'lembaga_id' => $lembagaId,
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => $request->kode_jurusan,
            'deskripsi' => $request->deskripsi,
            'kapasitas_maksimal' => $request->kapasitas_maksimal,
            'kompetensi_keahlian' => $request->kompetensi_keahlian,
        ]);

        return redirect()->route('lembaga.jurusan.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jurusan = Jurusan::where('lembaga_id', $lembagaId)->with(['siswa', 'kelas'])->findOrFail($id);
        
        return view('lembaga.jurusan.show', compact('lembaga', 'jurusan'));
    }

    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jurusan = Jurusan::where('lembaga_id', $lembagaId)->findOrFail($id);

        return view('lembaga.jurusan.edit', compact('lembaga', 'jurusan'));
    }

    public function update(Request $request, $lembagaId, $id)
    {
        $jurusan = Jurusan::where('lembaga_id', $lembagaId)->findOrFail($id);

        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'kode_jurusan' => 'required|string|max:50|unique:jurusan,kode_jurusan,' . $jurusan->id,
            'deskripsi' => 'nullable|string',
            'kapasitas_maksimal' => 'required|integer|min:1',
            'kompetensi_keahlian' => 'nullable|string|max:255',
        ]);

        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => $request->kode_jurusan,
            'deskripsi' => $request->deskripsi,
            'kapasitas_maksimal' => $request->kapasitas_maksimal,
            'kompetensi_keahlian' => $request->kompetensi_keahlian,
        ]);

        return redirect()->route('lembaga.jurusan.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Jurusan berhasil diperbarui');
    }

    public function destroy($lembagaId, $id)
    {
        $jurusan = Jurusan::where('lembaga_id', $lembagaId)->findOrFail($id);

        // Cek apakah jurusan masih memiliki siswa atau kelas
        if ($jurusan->siswa()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus jurusan yang masih memiliki siswa');
        }

        if ($jurusan->kelas()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus jurusan yang masih memiliki kelas');
        }

        $jurusan->delete();

        return redirect()->route('lembaga.jurusan.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Jurusan berhasil dihapus');
    }
}
