<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\PenerimaanSiswaBaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenerimaanSiswaBaruController extends Controller
{
    public function index($lembagaId, Request $request)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $query = PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_pendaftaran', $request->status);
        }

        // Filter by class
        if ($request->filled('kelas_tujuan')) {
            $query->where('kelas_tujuan', $request->kelas_tujuan);
        }

        // Search by name or NIK
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        $pendaftaran = $query->orderBy('tanggal_daftar', 'desc')->paginate(15);

        // Return JSON for AJAX requests
        if ($request->ajax || $request->has('ajax')) {
            return response()->json([
                'success' => true,
                'data' => $pendaftaran->items(),
                'pagination' => [
                    'current_page' => $pendaftaran->currentPage(),
                    'last_page' => $pendaftaran->lastPage(),
                    'total' => $pendaftaran->total()
                ]
            ]);
        }

        // Get unique kelas_tujuan for filter
        $kelasTujuanList = PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id)
            ->distinct()
            ->pluck('kelas_tujuan');

        return view('lembaga.penerimaan-siswa.index', compact('pendaftaran', 'kelasTujuanList', 'lembaga'));
    }

    public function show($lembagaId, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $pendaftaran = PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);
        
        // Get kelas list for the modal
        $kelasList = \App\Models\Kelas::where('lembaga_id', $lembaga->id)
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('lembaga.penerimaan-siswa.show', compact('pendaftaran', 'lembaga', 'kelasList'));
    }

    public function daftarSiswa($lembagaId, $id, Request $request)
    {
        \Log::info('daftarSiswa method started', ['lembaga_id' => $lembagaId, 'ppdb_id' => $id]);
        
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $pendaftaran = PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        \Log::info('Found PPDB data', ['status' => $pendaftaran->status_pendaftaran]);

        // Validasi bahwa status harus diterima
        if ($pendaftaran->status_pendaftaran !== 'diterima') {
            \Log::warning('PPDB status not diterima', ['current_status' => $pendaftaran->status_pendaftaran]);
            return redirect()->route('lembaga.penerimaan-siswa.show', [
                'lembaga' => $lembagaId, 
                'id' => $id
            ])->with('error', 'Hanya pendaftaran yang diterima yang bisa didaftarkan ke siswa');
        }

        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_masuk' => 'required|integer|min:2020|max:' . (date('Y') + 1),
            'catatan' => 'nullable|string|max:1000'
        ]);

        \Log::info('Validation passed', $request->all());

        try {
            // Cek apakah siswa sudah terdaftar berdasarkan NIK (sekarang sudah ada kolom NIK)
            $existingSiswa = \App\Models\Siswa::where('nik', $pendaftaran->nik)->first();
            
            if ($existingSiswa) {
                \Log::warning('Siswa already exists', ['nik' => $pendaftaran->nik]);
                return redirect()->route('lembaga.penerimaan-siswa.show', [
                    'lembaga' => $lembagaId, 
                    'id' => $id
                ])->with('error', 'Siswa dengan NIK ini sudah terdaftar dalam sistem');
            }

            \Log::info('Creating new siswa record');

            // Buat data siswa baru dengan semua kolom yang diperlukan
            $siswa = \App\Models\Siswa::create([
                'nama' => $pendaftaran->nama_lengkap,
                'nik' => $pendaftaran->nik,
                'tempat_lahir' => $pendaftaran->tempat_lahir,
                'tanggal_lahir' => $pendaftaran->tanggal_lahir,
                'jenis_kelamin' => $pendaftaran->jenis_kelamin == 'L' ? 'L' : 'P',
                'alamat' => $pendaftaran->alamat,
                'no_telp' => $pendaftaran->no_hp,
                'email' => $pendaftaran->email,
                'agama' => $pendaftaran->agama ?? 'Islam',
                'nama_ayah' => $pendaftaran->nama_ayah,
                'pekerjaan_ayah' => $pendaftaran->pekerjaan_ayah,
                'nama_ibu' => $pendaftaran->nama_ibu,
                'pekerjaan_ibu' => $pendaftaran->pekerjaan_ibu,
                'asal_sekolah' => $pendaftaran->asal_sekolah,
                'kelas_id' => $request->kelas_id,
                'lembaga_id' => $lembaga->id,
                'tanggal_masuk' => now(),
                'tahun_masuk' => $request->tahun_masuk,
                'status_aktif' => true,
                'nis' => $this->generateNIS($lembaga->id)
            ]);

            \Log::info('Siswa created', ['siswa_id' => $siswa->id]);

            // Buat entry buku induk dengan struktur yang benar
            \App\Models\BukuInduk::create([
                'siswa_id' => $siswa->id,
                'nomor_induk' => $siswa->nis, // Gunakan NIS sebagai nomor induk
                'nisn' => null, // Akan di-generate nanti
                'tahun_masuk' => $request->tahun_masuk,
                'tanggal_masuk' => now(),
                'asal_sekolah' => $pendaftaran->asal_sekolah,
                'status_verifikasi' => 'verified',
                'tanggal_verifikasi' => now(),
                'verified_by' => Auth::id(),
                'catatan_khusus' => 'Didaftarkan dari PPDB pada ' . now()->format('d/m/Y H:i:s') . 
                                  ($request->catatan ? '. ' . $request->catatan : '')
            ]);

            \Log::info('BukuInduk created');

            // Update status pendaftaran jika belum
            if ($pendaftaran->status_verifikasi !== 'verified') {
                $pendaftaran->update([
                    'status_verifikasi' => 'verified',
                    'verified_at' => now(),
                    'verified_by' => Auth::id()
                ]);
                \Log::info('PPDB status updated to verified');
            }

            \Log::info('daftarSiswa completed successfully');

            return redirect()->route('lembaga.penerimaan-siswa.show', [
                'lembaga' => $lembagaId, 
                'id' => $id
            ])->with('success', 'Berhasil mendaftarkan siswa ke sistem! ID Siswa: ' . $siswa->id);

        } catch (\Exception $e) {
            \Log::error('daftarSiswa failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('lembaga.penerimaan-siswa.show', [
                'lembaga' => $lembagaId, 
                'id' => $id
            ])->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate NIS untuk siswa baru
     */
    private function generateNIS($lembagaId)
    {
        \Log::info('Generating NIS for lembaga', ['lembaga_id' => $lembagaId]);
        
        $year = date('Y');
        $prefix = $year . str_pad($lembagaId, 2, '0', STR_PAD_LEFT);
        
        try {
            // Cari NIS terakhir untuk tahun dan lembaga ini dengan query yang lebih efisien
            $lastNumber = \DB::table('siswa')
                ->join('kelas', 'siswa.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembagaId)
                ->where('siswa.nis', 'like', $prefix . '%')
                ->orderBy('siswa.nis', 'desc')
                ->value('siswa.nis');

            if ($lastNumber) {
                $newNumber = intval(substr($lastNumber, -4)) + 1;
            } else {
                $newNumber = 1;
            }

            $nis = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
            \Log::info('Generated NIS', ['nis' => $nis]);
            
            return $nis;
            
        } catch (\Exception $e) {
            \Log::error('Failed to generate NIS', ['error' => $e->getMessage()]);
            // Fallback: generate simple NIS
            return $prefix . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        }
    }

    public function verifikasi($lembagaId, Request $request, $id)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        $pendaftaran = PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id)
            ->findOrFail($id);

        $request->validate([
            'status' => 'required|in:diterima,ditolak,menunggu_daftar_ulang',
            'catatan' => 'nullable|string|max:1000'
        ]);

        $pendaftaran->update([
            'status_pendaftaran' => $request->status,
            'catatan' => $request->catatan,
            'tanggal_verifikasi' => now()
        ]);

        // Jika status diubah menjadi "diterima", otomatis buat entry buku induk
        if ($request->status === 'diterima') {
            $this->createBukuIndukFromPpdb($pendaftaran);
        }

        return redirect()->route('lembaga.penerimaan-siswa.show', ['lembaga' => $lembaga->id, 'id' => $id])
            ->with('success', 'Status pendaftaran berhasil diperbarui.' . 
                ($request->status === 'diterima' ? ' Siswa telah ditambahkan ke buku induk.' : ''));
    }

    public function formPendaftaran($lembagaId)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);
        return view('lembaga.penerimaan-siswa.form-pendaftaran', compact('lembaga'));
    }

    public function storePendaftaran(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'required|exists:lembaga,id',
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:penerimaan_siswa_barus,nik',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'email' => 'nullable|email',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'asal_sekolah' => 'nullable|string|max:255',
            'kelas_tujuan' => 'required|string|max:50',
            'nilai_rata_rata' => 'nullable|numeric|min:0|max:100',
            'foto_siswa' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_kartu_keluarga' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_akte_lahir' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $data = $request->except(['foto_siswa', 'file_kartu_keluarga', 'file_akte_lahir', 'file_ijazah']);
        $data['tanggal_daftar'] = now();
        $data['status_pendaftaran'] = 'pending';

        // Handle file uploads
        if ($request->hasFile('foto_siswa')) {
            $data['foto_siswa'] = $request->file('foto_siswa')->store('penerimaan/foto', 'public');
        }

        if ($request->hasFile('file_kartu_keluarga')) {
            $data['file_kartu_keluarga'] = $request->file('file_kartu_keluarga')->store('penerimaan/kartu-keluarga', 'public');
        }

        if ($request->hasFile('file_akte_lahir')) {
            $data['file_akte_lahir'] = $request->file('file_akte_lahir')->store('penerimaan/akte-lahir', 'public');
        }

        if ($request->hasFile('file_ijazah')) {
            $data['file_ijazah'] = $request->file('file_ijazah')->store('penerimaan/ijazah', 'public');
        }

        $pendaftaran = PenerimaanSiswaBaru::create($data);

        return redirect()->route('penerimaan.success')
            ->with('success', 'Pendaftaran berhasil! Silakan tunggu proses verifikasi dari lembaga.')
            ->with('pendaftaran_id', $pendaftaran->id);
    }

    public function downloadFile($id, $fileType)
    {
        $pendaftaran = PenerimaanSiswaBaru::where('lembaga_id', Auth::user()->lembaga_id)
            ->findOrFail($id);

        $allowedTypes = ['foto_siswa', 'file_kartu_keluarga', 'file_akte_lahir', 'file_ijazah'];
        
        if (!in_array($fileType, $allowedTypes) || !$pendaftaran->$fileType) {
            abort(404);
        }

        $filePath = storage_path('app/public/' . $pendaftaran->$fileType);
        
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath);
    }

    public function export(Request $request)
    {
        $lembagaId = Auth::user()->lembaga_id;
        $query = PenerimaanSiswaBaru::where('lembaga_id', $lembagaId);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status_pendaftaran', $request->status);
        }

        if ($request->filled('kelas_tujuan')) {
            $query->where('kelas_tujuan', $request->kelas_tujuan);
        }

        $pendaftaran = $query->orderBy('tanggal_daftar', 'desc')->get();

        // Generate CSV or Excel export
        $filename = 'penerimaan_siswa_baru_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pendaftaran) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Nama Lengkap', 'NIK', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin',
                'Alamat', 'No HP', 'Email', 'Nama Ayah', 'Pekerjaan Ayah',
                'Nama Ibu', 'Pekerjaan Ibu', 'Asal Sekolah', 'Kelas Tujuan',
                'Nilai Rata-rata', 'Status', 'Tanggal Daftar', 'Tanggal Verifikasi', 'Catatan'
            ]);

            // CSV Data
            foreach ($pendaftaran as $item) {
                fputcsv($file, [
                    $item->nama_lengkap,
                    $item->nik,
                    $item->tempat_lahir,
                    $item->tanggal_lahir,
                    $item->jenis_kelamin,
                    $item->alamat,
                    $item->no_hp,
                    $item->email,
                    $item->nama_ayah,
                    $item->pekerjaan_ayah,
                    $item->nama_ibu,
                    $item->pekerjaan_ibu,
                    $item->asal_sekolah,
                    $item->kelas_tujuan,
                    $item->nilai_rata_rata,
                    $item->status_pendaftaran,
                    $item->tanggal_daftar,
                    $item->tanggal_verifikasi,
                    $item->catatan
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Membuat entry buku induk otomatis dari data PPDB yang diterima
     */
    private function createBukuIndukFromPpdb($ppdb)
    {
        try {
            // Cek apakah siswa dengan NIK yang sama sudah ada
            $existingSiswa = \App\Models\Siswa::where('nik', $ppdb->nik)->first();
            
            if (!$existingSiswa) {
                // Buat siswa baru
                $siswa = \App\Models\Siswa::create([
                    'nama' => $ppdb->nama_lengkap,
                    'nik' => $ppdb->nik,
                    'tempat_lahir' => $ppdb->tempat_lahir,
                    'tanggal_lahir' => $ppdb->tanggal_lahir,
                    'jenis_kelamin' => $ppdb->jenis_kelamin,
                    'alamat' => $ppdb->alamat,
                    'no_telp' => $ppdb->no_hp,
                    'email' => $ppdb->email,
                    'nama_ayah' => $ppdb->nama_ayah,
                    'pekerjaan_ayah' => $ppdb->pekerjaan_ayah,
                    'nama_ibu' => $ppdb->nama_ibu,
                    'pekerjaan_ibu' => $ppdb->pekerjaan_ibu,
                    'asal_sekolah' => $ppdb->asal_sekolah,
                    'kelas_id' => $this->getDefaultKelasId($ppdb->lembaga_id, $ppdb->kelas_tujuan),
                    'tahun_masuk' => date('Y'),
                    'status_aktif' => true
                ]);

                // Cek apakah sudah ada buku induk untuk siswa ini
                $existingBukuInduk = \App\Models\BukuInduk::where('siswa_id', $siswa->id)->first();
                
                if (!$existingBukuInduk) {
                    // Buat buku induk baru
                    \App\Models\BukuInduk::create([
                        'siswa_id' => $siswa->id,
                        'nisn' => null, // Will be generated later
                        'tahun_masuk' => date('Y'),
                        'status_verifikasi' => 'verified',
                        'catatan_khusus' => 'Otomatis ditambahkan dari PPDB pada ' . now()->format('d/m/Y H:i:s'),
                        'verified_by' => auth()->id(),
                        'verified_at' => now()
                    ]);
                }
            } else {
                // Jika siswa sudah ada, cek apakah sudah ada buku induknya
                $existingBukuInduk = \App\Models\BukuInduk::where('siswa_id', $existingSiswa->id)->first();
                
                if (!$existingBukuInduk) {
                    // Buat buku induk untuk siswa yang sudah ada
                    \App\Models\BukuInduk::create([
                        'siswa_id' => $existingSiswa->id,
                        'nisn' => null,
                        'tahun_masuk' => date('Y'),
                        'status_verifikasi' => 'verified',
                        'catatan_khusus' => 'Otomatis ditambahkan dari PPDB pada ' . now()->format('d/m/Y H:i:s'),
                        'verified_by' => auth()->id(),
                        'verified_at' => now()
                    ]);
                }
            }

        } catch (\Exception $e) {
            \Log::error('Error creating buku induk from PPDB: ' . $e->getMessage());
        }
    }

    /**
     * Mendapatkan kelas default berdasarkan kelas tujuan
     */
    private function getDefaultKelasId($lembagaId, $kelasTujuan)
    {
        // Cari kelas berdasarkan nama kelas tujuan dan lembaga
        $kelas = \App\Models\Kelas::where('lembaga_id', $lembagaId)
            ->where('nama_kelas', 'like', '%' . $kelasTujuan . '%')
            ->first();
            
        if ($kelas) {
            return $kelas->id;
        }
        
        // Jika tidak ditemukan, ambil kelas pertama di lembaga tersebut
        $defaultKelas = \App\Models\Kelas::where('lembaga_id', $lembagaId)->first();
        
        return $defaultKelas ? $defaultKelas->id : 1; // fallback ke kelas ID 1
    }

    /**
     * Show the form for creating a new student admission.
     */
    public function create()
    {
        $lembaga_id = session('lembaga_id');
        if (!$lembaga_id) {
            return redirect()->route('home')->with('error', 'Silakan pilih lembaga terlebih dahulu.');
        }

        $jenjangOptions = \App\Models\Jenjang::all();
        $kelasOptions = \App\Models\Kelas::where('lembaga_id', $lembaga_id)->get();

        return view('lembaga.penerimaan-siswa-baru.create', compact('jenjangOptions', 'kelasOptions'));
    }

    /**
     * Store a newly created student admission in storage.
     */
    public function store(Request $request)
    {
        $lembaga_id = session('lembaga_id');
        if (!$lembaga_id) {
            return redirect()->route('home')->with('error', 'Silakan pilih lembaga terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|max:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'pendidikan_ayah' => 'nullable|string|max:255',
            'pendidikan_ibu' => 'nullable|string|max:255',
            'penghasilan_orangtua' => 'nullable|string|max:255',
            'no_telepon_orangtua' => 'nullable|string|max:20',
            'jenjang_id' => 'required|exists:jenjangs,id',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $validated['lembaga_id'] = $lembaga_id;
        $validated['status'] = 'pending';
        $validated['tanggal_daftar'] = now();

        try {
            $penerimaan = \App\Models\PenerimaanSiswaBaru::create($validated);
            return redirect()->route('lembaga.penerimaan-siswa-baru.show', $penerimaan->id)
                           ->with('success', 'Data penerimaan siswa baru berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified student admission.
     */
    public function edit($id)
    {
        $lembaga_id = session('lembaga_id');
        if (!$lembaga_id) {
            return redirect()->route('home')->with('error', 'Silakan pilih lembaga terlebih dahulu.');
        }

        $penerimaan = \App\Models\PenerimaanSiswaBaru::where('id', $id)
                                                    ->where('lembaga_id', $lembaga_id)
                                                    ->firstOrFail();

        $jenjangOptions = \App\Models\Jenjang::all();
        $kelasOptions = \App\Models\Kelas::where('lembaga_id', $lembaga_id)->get();

        return view('lembaga.penerimaan-siswa-baru.edit', compact('penerimaan', 'jenjangOptions', 'kelasOptions'));
    }

    /**
     * Update the specified student admission in storage.
     */
    public function update(Request $request, $id)
    {
        $lembaga_id = session('lembaga_id');
        if (!$lembaga_id) {
            return redirect()->route('home')->with('error', 'Silakan pilih lembaga terlebih dahulu.');
        }

        $penerimaan = \App\Models\PenerimaanSiswaBaru::where('id', $id)
                                                    ->where('lembaga_id', $lembaga_id)
                                                    ->firstOrFail();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'nullable|string|max:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'pendidikan_ayah' => 'nullable|string|max:255',
            'pendidikan_ibu' => 'nullable|string|max:255',
            'penghasilan_orangtua' => 'nullable|string|max:255',
            'no_telepon_orangtua' => 'nullable|string|max:20',
            'jenjang_id' => 'required|exists:jenjangs,id',
            'kelas_id' => 'required|exists:kelas,id',
            'status' => 'required|in:pending,diterima,ditolak'
        ]);

        try {
            $penerimaan->update($validated);
            return redirect()->route('lembaga.penerimaan-siswa-baru.show', $penerimaan->id)
                           ->with('success', 'Data penerimaan siswa baru berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified student admission from storage.
     */
    public function destroy($id)
    {
        $lembaga_id = session('lembaga_id');
        if (!$lembaga_id) {
            return redirect()->route('home')->with('error', 'Silakan pilih lembaga terlebih dahulu.');
        }

        $penerimaan = \App\Models\PenerimaanSiswaBaru::where('id', $id)
                                                    ->where('lembaga_id', $lembaga_id)
                                                    ->firstOrFail();

        try {
            $penerimaan->delete();
            return redirect()->route('lembaga.penerimaan-siswa-baru.index')
                           ->with('success', 'Data penerimaan siswa baru berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
