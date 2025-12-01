<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\JenisBiaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JenisBiayaController extends Controller
{
    public function index($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembagaId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('lembaga.financial.jenis-biaya.index', compact('lembaga', 'jenisBiaya'));
    }

    public function create($lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);

        return view('lembaga.financial.jenis-biaya.create', compact('lembaga'));
    }

    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:20|unique:jenis_biayas,kode',
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,non-aktif',
            'keterangan' => 'nullable|string',
        ]);

        JenisBiaya::create([
            'nama' => $request->nama,
            'kode' => $request->kode,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'lembaga_id' => $lembagaId,
            'created_by' => Auth::user()->name ?? 'System',
            'status' => $request->status
        ]);

        return redirect()->route('lembaga.financial.jenis-biaya.index', $lembagaId)
            ->with('success', 'Jenis biaya berhasil ditambahkan.');
    }

    public function show($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembagaId)->findOrFail($id);

        return view('lembaga.financial.jenis-biaya.show', compact('lembaga', 'jenisBiaya'));
    }

    public function edit($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembagaId)->findOrFail($id);

        return view('lembaga.financial.jenis-biaya.edit', compact('lembaga', 'jenisBiaya'));
    }

    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembagaId)->findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:20|unique:jenis_biayas,kode,' . $id,
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,non-aktif',
            'keterangan' => 'nullable|string',
        ]);

        $jenisBiaya->update([
            'nama' => $request->nama,
            'kode' => $request->kode,
            'nominal' => $request->nominal,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('lembaga.financial.jenis-biaya.index', $lembagaId)
            ->with('success', 'Jenis biaya berhasil diperbarui.');
    }

    public function destroy($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $jenisBiaya = JenisBiaya::where('lembaga_id', $lembagaId)->findOrFail($id);

        $jenisBiaya->delete();

        return redirect()->route('lembaga.financial.jenis-biaya.index', $lembagaId)
            ->with('success', 'Jenis biaya berhasil dihapus.');
    }
}
