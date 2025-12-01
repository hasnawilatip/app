<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Yayasan;
use App\Models\Lembaga;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;

class YayasanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil semua yayasan dengan lembaga terkait
        $yayasans = Yayasan::with(['lembagas' => function($query) {
            $query->select('id', 'yayasan_id', 'nama', 'jenis', 'status');
        }])->get();
        
        // Jika tidak ada yayasan, buat default yayasan terlebih dahulu
        if ($yayasans->count() == 0) {
            $yayasan = Yayasan::create([
                'nama' => 'Yayasan Pendidikan',
                'kode' => 'YPD001',
                'alamat' => 'Alamat belum diisi',
                'kota' => '',
                'provinsi' => '',
                'telepon' => '',
                'email' => '',
                'website' => '',
                'tahun_berdiri' => date('Y'),
                'akreditasi' => '',
                'visi' => 'Menjadi yayasan pendidikan terdepan',
                'misi' => 'Mencerdaskan kehidupan bangsa',
                'status' => true
            ]);
            
            $yayasans = collect([$yayasan]);
        }
        
        // Statistics
        $totalLembaga = Lembaga::count();
        $totalAdminLembaga = User::whereHas('userRoles', function($query) {
                                    $query->where('role_name', 'admin_lembaga')
                                        ->where('is_active', true);
                                })->count();
        $totalSiswa = Siswa::count();
        $totalGuru = User::whereHas('userRoles', function($query) {
                            $query->where('role_name', 'guru')
                                ->where('is_active', true);
                        })->count();
        
        return view('admin.yayasan.index', compact(
            'yayasans',
            'totalLembaga', 
            'totalAdminLembaga',
            'totalGuru',
            'totalSiswa'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.yayasan.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50|unique:yayasan,kode',
            'alamat' => 'required|string',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('yayasan/logos', 'public');
            $data['logo'] = $logoPath;
        }

        $yayasan = Yayasan::create($data);

        return redirect()->route('admin.yayasan.index')
                         ->with('success', 'Yayasan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $yayasan = Yayasan::with(['lembagas' => function($query) {
            $query->withCount('siswa');
        }])->findOrFail($id);
        
        return view('admin.yayasan.show', compact('yayasan'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $yayasan = Yayasan::findOrFail($id);
        return view('admin.yayasan.edit', compact('yayasan'));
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
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50|unique:yayasan,kode,' . $id,
            'alamat' => 'required|string',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $yayasan = Yayasan::findOrFail($id);
        $data = $request->except('logo');

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($yayasan->logo && file_exists(storage_path('app/public/' . $yayasan->logo))) {
                unlink(storage_path('app/public/' . $yayasan->logo));
            }

            $logoPath = $request->file('logo')->store('yayasan/logos', 'public');
            $data['logo'] = $logoPath;
        }

        $yayasan->update($data);

        return redirect()->route('admin.yayasan.index')
                         ->with('success', 'Profil yayasan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Yayasan  $yayasan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Yayasan $yayasan)
    {
        try {
            // Check if yayasan has any lembaga
            if ($yayasan->lembagas()->count() > 0) {
                return redirect()->route('admin.yayasan.index')
                                ->with('error', 'Tidak dapat menghapus yayasan yang masih memiliki lembaga. Hapus atau pindahkan lembaga terlebih dahulu.');
            }

            $namaYayasan = $yayasan->nama;
            $yayasan->delete();

            return redirect()->route('admin.yayasan.index')
                           ->with('success', "Yayasan '{$namaYayasan}' berhasil dihapus.");
        } catch (\Exception $e) {
            return redirect()->route('admin.yayasan.index')
                           ->with('error', 'Terjadi kesalahan saat menghapus yayasan: ' . $e->getMessage());
        }
    }
    
    /**
     * Show yayasan dashboard with statistics
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        $yayasan = Yayasan::with(['lembagas' => function($query) {
            $query->withCount('siswa');
        }])->first();
        
        if (!$yayasan) {
            return redirect()->route('admin.yayasan.index')
                           ->with('warning', 'Belum ada data yayasan yang tersedia.');
        }
        
        $stats = [
            'total_lembaga' => $yayasan->lembagas ? $yayasan->lembagas->count() : 0,
            'total_siswa' => $yayasan->lembagas ? $yayasan->lembagas->sum('siswa_count') : 0,
            'total_users' => User::count(),
            'lembaga_aktif' => $yayasan->lembagas ? $yayasan->lembagas->where('status', 'active')->count() : 0,
        ];
        
        return view('admin.yayasan.dashboard', compact('yayasan', 'stats'));
    }
}
