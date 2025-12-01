<?php

namespace App\Http\Controllers;

use App\Models\Jenjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenjangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jenjang = Jenjang::active()->orderBy('tingkat_awal')->get();
        return view('lembaga.master.jenjang.index', compact('jenjang'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('lembaga.master.jenjang.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:100',
            'tingkat_awal' => 'required|integer|min:1|max:12',
            'tingkat_akhir' => 'required|integer|min:1|max:12|gte:tingkat_awal',
            'kode' => 'required|string|max:10|unique:jenjang,kode',
            'has_jurusan' => 'boolean',
            'has_ujian_nasional' => 'boolean',
            'deskripsi' => 'nullable|string',
        ], [
            'tingkat_akhir.gte' => 'Tingkat akhir harus lebih besar atau sama dengan tingkat awal.',
            'kode.unique' => 'Kode jenjang sudah digunakan.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Jenjang::create($request->all());

        return redirect()->route('jenjang.index')
            ->with('success', 'Jenjang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  Jenjang  $jenjang
     * @return \Illuminate\Http\Response
     */
    public function show(Jenjang $jenjang)
    {
        $jenjang->load('lembaga');
        return view('lembaga.master.jenjang.show', compact('jenjang'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  Jenjang  $jenjang
     * @return \Illuminate\Http\Response
     */
    public function edit(Jenjang $jenjang)
    {
        return view('lembaga.master.jenjang.edit', compact('jenjang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Jenjang  $jenjang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Jenjang $jenjang)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:100',
            'tingkat_awal' => 'required|integer|min:1|max:12',
            'tingkat_akhir' => 'required|integer|min:1|max:12|gte:tingkat_awal',
            'kode' => 'required|string|max:10|unique:jenjang,kode,' . $jenjang->id,
            'has_jurusan' => 'boolean',
            'has_ujian_nasional' => 'boolean',
            'deskripsi' => 'nullable|string',
        ], [
            'tingkat_akhir.gte' => 'Tingkat akhir harus lebih besar atau sama dengan tingkat awal.',
            'kode.unique' => 'Kode jenjang sudah digunakan.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $jenjang->update($request->all());

        return redirect()->route('jenjang.index')
            ->with('success', 'Jenjang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Jenjang  $jenjang
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jenjang $jenjang)
    {
        // Check if jenjang is being used by any lembaga
        if ($jenjang->lembaga()->count() > 0) {
            return redirect()->route('jenjang.index')
                ->with('error', 'Jenjang tidak dapat dihapus karena sedang digunakan oleh lembaga.');
        }

        $jenjang->delete();

        return redirect()->route('jenjang.index')
            ->with('success', 'Jenjang berhasil dihapus.');
    }

    /**
     * Toggle jenjang status (active/inactive)
     *
     * @param  Jenjang  $jenjang
     * @return \Illuminate\Http\Response
     */
    public function toggleStatus(Jenjang $jenjang)
    {
        $jenjang->update(['is_active' => !$jenjang->is_active]);

        $status = $jenjang->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('jenjang.index')
            ->with('success', "Jenjang berhasil {$status}.");
    }
}
