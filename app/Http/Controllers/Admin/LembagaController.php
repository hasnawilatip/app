<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Yayasan;
use Illuminate\Http\Request;

class LembagaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lembaga = Lembaga::with('yayasan')->paginate(10);
        return view('admin.lembaga.index', compact('lembaga'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $yayasan = Yayasan::active()->get();
        return view('admin.lembaga.create', compact('yayasan'));
    }

    /**
     * Toggle status lembaga
     */
    public function toggleStatus(Lembaga $lembaga)
    {
        $lembaga->update(['status' => !$lembaga->status]);
        
        $message = $lembaga->status ? 'Lembaga diaktifkan' : 'Lembaga dinonaktifkan';
        return response()->json(['message' => $message]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'yayasan_id' => 'required|exists:yayasan,id',
            'nama' => 'required|string|max:255',
            'npsn' => 'nullable|string|size:8|regex:/^[0-9]{8}$/',
            'nsm' => 'nullable|string|size:12|regex:/^[0-9]{12}$/',
            'jenis' => 'required|in:MI,MTs,MA,Lainnya',
            'alamat' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'kepala_sekolah' => 'nullable|string|max:255',
            'kode_lembaga' => 'nullable|string|max:10|unique:lembaga,kode_lembaga',
            'status' => 'nullable|boolean',
            'logo' => 'nullable|image|max:2048' // 2MB max
        ]);
        
        // Generate kode_lembaga if not provided
        if (empty($validated['kode_lembaga'])) {
            $jenis = $validated['jenis'];
            $count = \App\Models\Lembaga::where('jenis', $jenis)->count() + 1;
            $validated['kode_lembaga'] = $jenis . str_pad($count, 3, '0', STR_PAD_LEFT);
            
            // Ensure uniqueness
            while (\App\Models\Lembaga::where('kode_lembaga', $validated['kode_lembaga'])->exists()) {
                $count++;
                $validated['kode_lembaga'] = $jenis . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        }
        
        // Handle logo upload if present
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('lembaga', 'public');
            $validated['logo'] = $logoPath;
        }
        
        // Set status
        $validated['status'] = $request->has('status') ? 1 : 0;
        
        Lembaga::create($validated);
        
        flash('Lembaga berhasil ditambahkan')->success();
        return redirect()->route('admin.lembaga.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $lembaga = Lembaga::with(['yayasan', 'guru', 'kelas', 'mataPelajaran'])
            ->withCount(['guru', 'kelas', 'mataPelajaran'])
            ->findOrFail($id);
        
        // Get siswa count through relationship
        $lembaga->siswa_count = $lembaga->siswa()->count();
        
        // Get recent guru and siswa for listing
        $recentGuru = $lembaga->guru()->with('user')->latest()->limit(5)->get();
        $recentSiswa = $lembaga->siswa()->latest()->limit(5)->get();
        
        return view('admin.lembaga.show', compact('lembaga', 'recentGuru', 'recentSiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $lembaga = Lembaga::findOrFail($id);
        $yayasan = Yayasan::active()->get();
        return view('admin.lembaga.edit', compact('lembaga', 'yayasan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $lembaga = Lembaga::findOrFail($id);
        
        $validated = $request->validate([
            'yayasan_id' => 'required|exists:yayasan,id',
            'nama' => 'required|string|max:255',
            'npsn' => 'nullable|string|size:8|regex:/^[0-9]{8}$/',
            'nsm' => 'nullable|string|size:12|regex:/^[0-9]{12}$/',
            'jenis' => 'required|in:MI,MTs,MA,Lainnya',
            'alamat' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'kepala_sekolah' => 'nullable|string|max:255',
            'kode_lembaga' => 'nullable|string|max:10|unique:lembaga,kode_lembaga,' . $id,
            'status' => 'nullable|boolean'
        ]);
        
        // Generate kode_lembaga if not provided (untuk edit juga)
        if (empty($validated['kode_lembaga'])) {
            $jenis = $validated['jenis'];
            $count = \App\Models\Lembaga::where('jenis', $jenis)->where('id', '!=', $id)->count() + 1;
            $validated['kode_lembaga'] = $jenis . str_pad($count, 3, '0', STR_PAD_LEFT);
            
            // Ensure uniqueness
            while (\App\Models\Lembaga::where('kode_lembaga', $validated['kode_lembaga'])->where('id', '!=', $id)->exists()) {
                $count++;
                $validated['kode_lembaga'] = $jenis . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        }
        
        // Handle logo upload if present
        if ($request->hasFile('logo')) {
            $request->validate([
                'logo' => 'image|max:2048' // 2MB max
            ]);
            
            // Delete old logo if exists
            if ($lembaga->logo && file_exists(storage_path('app/public/' . $lembaga->logo))) {
                unlink(storage_path('app/public/' . $lembaga->logo));
            }
            
            $logoPath = $request->file('logo')->store('lembaga', 'public');
            $validated['logo'] = $logoPath;
        }
        
        // Set status
        $validated['status'] = $request->has('status') ? 1 : 0;
        
        $lembaga->update($validated);
        
        flash('Lembaga berhasil diperbarui')->success();
        return redirect()->route('admin.lembaga.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
