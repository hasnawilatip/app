<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\BukuInduk;
use App\Models\Lembaga;
use App\Models\Siswa;
use Illuminate\Http\Request;

class BukuIndukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // First, ensure all students in this lembaga have buku induk records
        $this->ensureAllStudentsHaveBukuInduk($lembagaId);
        
        // Start query for buku induk with relationships
        $query = BukuInduk::with(['siswa.kelasRelation', 'siswa.jurusanRelation', 'verifiedBy'])
            ->whereHas('siswa.kelasRelation', function($kelasQuery) use ($lembagaId) {
                $kelasQuery->where('lembaga_id', $lembagaId);
            });

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($siswaQuery) use ($search) {
                $siswaQuery->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nis', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%');
            })->orWhere('nisn', 'like', '%' . $search . '%');
        }

        // Apply kelas filter
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($siswaQuery) use ($request) {
                $siswaQuery->where('kelas_id', $request->kelas_id);
            });
        }

        // Apply status verifikasi filter
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        // Apply tahun masuk filter
        if ($request->filled('tahun_masuk')) {
            $query->whereYear('tanggal_masuk', $request->tahun_masuk);
        }

        // Get paginated results
        $bukuInduk = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get kelas for filter dropdown
        $kelas = \App\Models\Kelas::where('lembaga_id', $lembagaId)->get();
        
        return view('lembaga.buku_induk.index', compact('lembaga', 'bukuInduk', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Get students from this lembaga who don't have buku induk yet
        $siswaList = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        })->whereDoesntHave('bukuInduk')->get();
        
        return view('lembaga.buku_induk.create', compact('lembaga', 'siswaList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'nomor_induk' => 'required|string|max:50|unique:buku_induk,nomor_induk',
            'tahun_masuk' => 'required|integer|min:1990|max:' . date('Y'),
            'asal_sekolah' => 'nullable|string|max:255',
            'riwayat_kesehatan' => 'nullable|string',
            'catatan_khusus' => 'nullable|string',
        ]);

        BukuInduk::create([
            'siswa_id' => $request->siswa_id,
            'nomor_induk' => $request->nomor_induk,
            'tahun_masuk' => $request->tahun_masuk,
            'asal_sekolah' => $request->asal_sekolah,
            'riwayat_kesehatan' => $request->riwayat_kesehatan,
            'catatan_khusus' => $request->catatan_khusus,
        ]);

        return redirect()->route('lembaga.users.buku-induk.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Buku induk siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $bukuInduk = BukuInduk::with('siswa.kelasRelation')->findOrFail($id);
        
        return view('lembaga.buku_induk.show', compact('lembaga', 'bukuInduk'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $bukuInduk = BukuInduk::with('siswa')->findOrFail($id);
        
        return view('lembaga.buku_induk.edit', compact('lembaga', 'bukuInduk'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $bukuInduk = BukuInduk::findOrFail($id);
        
        $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:buku_induk,nomor_induk,' . $id,
            'tahun_masuk' => 'required|integer|min:1990|max:' . date('Y'),
            'asal_sekolah' => 'nullable|string|max:255',
            'riwayat_kesehatan' => 'nullable|string',
            'catatan_khusus' => 'nullable|string',
        ]);

        $bukuInduk->update([
            'nomor_induk' => $request->nomor_induk,
            'tahun_masuk' => $request->tahun_masuk,
            'asal_sekolah' => $request->asal_sekolah,
            'riwayat_kesehatan' => $request->riwayat_kesehatan,
            'catatan_khusus' => $request->catatan_khusus,
        ]);

        return redirect()->route('lembaga.users.buku-induk.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Buku induk siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $bukuInduk = BukuInduk::findOrFail($id);
        
        $bukuInduk->delete();
        
        return redirect()->route('lembaga.users.buku-induk.index', ['lembaga' => $lembagaId])
                        ->with('success', 'Buku induk siswa berhasil dihapus.');
    }

    /**
     * Download template for import
     */
    public function downloadTemplate($lembagaId)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_buku_induk.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'siswa_nis',
                'nomor_induk', 
                'asal_sekolah',
                'tanggal_masuk',
                'nama_ayah',
                'nama_ibu',
                'alamat_lengkap',
                'no_telepon_ortu',
                'riwayat_kesehatan',
                'catatan_khusus'
            ]);
            
            // Sample data
            fputcsv($file, [
                '2024001',
                'BI001/2024',
                'SMP Negeri 1 Jakarta',
                '2024-07-15',
                'Ahmad Surya',
                'Siti Nurhaliza',
                'Jl. Merdeka No. 123, Jakarta',
                '081234567890',
                'Tidak ada riwayat penyakit serius',
                'Anak aktif dalam kegiatan olahraga'
            ]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import data from CSV/Excel
     */
    public function import(Request $request, $lembagaId)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:2048'
        ]);

        $lembaga = Lembaga::findOrFail($lembagaId);
        $file = $request->file('file');
        $errors = [];
        $imported = 0;

        try {
            $data = array_map('str_getcsv', file($file->path()));
            $headers = array_shift($data); // Remove header row

            foreach ($data as $index => $row) {
                $rowNum = $index + 2; // +2 because array is 0-indexed and we removed header
                
                if (count($row) < 4) {
                    $errors[] = "Baris {$rowNum}: Data tidak lengkap";
                    continue;
                }

                // Find siswa by NIS
                $siswa = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
                    $query->where('lembaga_id', $lembagaId);
                })->where('nis', $row[0])->first();

                if (!$siswa) {
                    $errors[] = "Baris {$rowNum}: Siswa dengan NIS {$row[0]} tidak ditemukan";
                    continue;
                }

                // Check if buku induk already exists
                if (BukuInduk::where('siswa_id', $siswa->id)->exists()) {
                    $errors[] = "Baris {$rowNum}: Buku induk untuk siswa {$siswa->nama} sudah ada";
                    continue;
                }

                // Check unique nomor_induk
                if (BukuInduk::where('nomor_induk', $row[1])->exists()) {
                    $errors[] = "Baris {$rowNum}: Nomor Induk {$row[1]} sudah digunakan";
                    continue;
                }

                try {
                    BukuInduk::create([
                        'siswa_id' => $siswa->id,
                        'nomor_induk' => $row[1],
                        'asal_sekolah' => $row[2] ?? null,
                        'tanggal_masuk' => $row[3] ?? null,
                        'nama_ayah' => $row[4] ?? null,
                        'nama_ibu' => $row[5] ?? null,
                        'alamat_lengkap' => $row[6] ?? null,
                        'no_telepon_ortu' => $row[7] ?? null,
                        'riwayat_kesehatan' => $row[8] ?? null,
                        'catatan_khusus' => $row[9] ?? null,
                        'status_verifikasi' => 'pending',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Baris {$rowNum}: Error saat menyimpan data - " . $e->getMessage();
                }
            }

            if ($imported > 0) {
                $message = "Berhasil import {$imported} data buku induk";
                if (count($errors) > 0) {
                    return redirect()->back()->with('success', $message)->with('import_errors', $errors);
                }
                return redirect()->back()->with('success', $message);
            } else {
                return redirect()->back()->with('error', 'Tidak ada data yang berhasil diimport')->with('import_errors', $errors);
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error saat memproses file: ' . $e->getMessage());
        }
    }

    /**
     * Update status verifikasi
     */
    public function updateStatus(Request $request, $lembagaId, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
            'alasan' => 'nullable|string'
        ]);

        $bukuInduk = BukuInduk::findOrFail($id);
        
        $bukuInduk->update([
            'status_verifikasi' => $request->status,
            'alasan_penolakan' => $request->status === 'rejected' ? $request->alasan : null,
            'tanggal_verifikasi' => $request->status === 'verified' ? now() : null,
            'verified_by' => $request->status === 'verified' ? auth()->id() : null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status verifikasi berhasil diupdate'
        ]);
    }

    /**
     * Generate NIS untuk siswa
     */
    public function generateNIS(Request $request, $lembagaId, $id)
    {
        $bukuInduk = BukuInduk::with('siswa')->findOrFail($id);
        
        if (!$bukuInduk->siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan'
            ]);
        }

        $oldNis = $bukuInduk->siswa->nis;
        
        // Cek apakah sudah format baru (19 digit)
        if ($oldNis && strlen($oldNis) === 19 && preg_match('/^\d{19}$/', $oldNis)) {
            return response()->json([
                'success' => false,
                'message' => 'NIS sudah menggunakan format baru: ' . $oldNis
            ]);
        }

        // Generate NIS baru menggunakan helper NISGenerator
        $lembaga = Lembaga::findOrFail($lembagaId);
        $tahunMasuk = date('Y', strtotime($bukuInduk->tanggal_masuk));
        
        try {
            $newNis = $lembaga->generateNis($tahunMasuk);
            
            // Update NIS siswa
            $bukuInduk->siswa->update(['nis' => $newNis]);
            
            $message = $oldNis 
                ? "NIS berhasil diupdate dari format lama ({$oldNis}) ke format baru" 
                : "NIS berhasil di-generate";
            
            return response()->json([
                'success' => true,
                'nis' => $newNis,
                'old_nis' => $oldNis,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate NIS: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Print buku induk
     */
    public function print($lembagaId, $id)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        $bukuInduk = BukuInduk::with('siswa.kelasRelation')->findOrFail($id);
        
        return view('lembaga.buku_induk.print', compact('lembaga', 'bukuInduk'));
    }

    /**
     * Print all buku induk for alumni archive
     */
    public function printAll(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        // Build query with filters
        $query = BukuInduk::with('siswa.kelasRelation')
            ->where('lembaga_id', $lembagaId);
        
        // Filter by tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $tahunAjaran = $request->tahun_ajaran;
            $years = explode('/', $tahunAjaran);
            if (count($years) == 2) {
                $startYear = $years[0];
                $endYear = $years[1];
                $query->whereYear('tanggal_masuk', '>=', $startYear)
                      ->whereYear('tanggal_masuk', '<=', $endYear);
            }
        }
        
        // Filter by kelas
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        // Filter by status siswa
        if ($request->filled('status_siswa')) {
            $query->where('status_siswa', $request->status_siswa);
        }
        
        // Filter by tahun masuk
        if ($request->filled('tahun_masuk')) {
            $query->whereYear('tanggal_masuk', $request->tahun_masuk);
        }
        
        $bukuIndukList = $query->orderBy('nomor_induk')->get();
        
        // Filter options for display
        $filterInfo = [];
        if ($request->filled('tahun_ajaran')) {
            $filterInfo[] = 'Tahun Ajaran: ' . $request->tahun_ajaran;
        }
        if ($request->filled('kelas_id')) {
            $kelas = \App\Models\Kelas::find($request->kelas_id);
            $filterInfo[] = 'Kelas: ' . ($kelas ? $kelas->nama : $request->kelas_id);
        }
        if ($request->filled('status_siswa')) {
            $filterInfo[] = 'Status: ' . ucfirst($request->status_siswa);
        }
        if ($request->filled('tahun_masuk')) {
            $filterInfo[] = 'Tahun Masuk: ' . $request->tahun_masuk;
        }
        
        $includeFoto = $request->boolean('include_foto', true);
        
        return view('lembaga.buku_induk.print_all', compact(
            'lembaga', 
            'bukuIndukList', 
            'filterInfo',
            'includeFoto'
        ));
    }

    /**
     * Import data from PPDB
     */
    public function importPpdb(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $request->validate([
            'selected_ids' => 'required|array',
            'selected_ids.*' => 'integer'
        ]);

        $selectedIds = $request->selected_ids;
        $importedCount = 0;

        try {
            // Get PPDB data from penerimaan_siswa_barus table
            $ppdbData = \App\Models\PenerimaanSiswaBaru::whereIn('id', $selectedIds)
                ->where('lembaga_id', $lembaga->id)
                ->where('status_pendaftaran', 'diterima')
                ->get();

            foreach ($ppdbData as $ppdb) {
                // Check if siswa already exists
                $existingSiswa = Siswa::where('nik', $ppdb->nik)->first();
                
                if (!$existingSiswa) {
                    // Create new siswa record
                    $siswa = Siswa::create([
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
                        'kelas_id' => 1, // Default kelas, bisa disesuaikan
                        'tahun_masuk' => date('Y'),
                        'status_aktif' => true
                    ]);

                    // Create buku induk record
                    BukuInduk::create([
                        'siswa_id' => $siswa->id,
                        'nisn' => null, // Will be generated later
                        'tahun_masuk' => date('Y'),
                        'status_verifikasi' => 'pending',
                        'catatan_khusus' => 'Diimpor dari PPDB pada ' . now()->format('d/m/Y H:i:s')
                    ]);

                    $importedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'imported_count' => $importedCount,
                'message' => "Berhasil mengimpor {$importedCount} data siswa"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get PPDB data for import
     */
    public function getPpdbData(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        try {
            // Get PPDB data yang sudah diterima dan belum ada di buku induk
            $ppdbData = \App\Models\PenerimaanSiswaBaru::where('lembaga_id', $lembaga->id)
                ->where('status_pendaftaran', 'diterima')
                ->whereNotExists(function($query) {
                    $query->select(\DB::raw(1))
                          ->from('siswa')
                          ->whereRaw('siswa.nik = penerimaan_siswa_barus.nik');
                })
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $ppdbData->map(function($ppdb) {
                    return [
                        'id' => $ppdb->id,
                        'nama_lengkap' => $ppdb->nama_lengkap,
                        'nik' => $ppdb->nik,
                        'asal_sekolah' => $ppdb->asal_sekolah,
                        'status_pendaftaran' => $ppdb->status_pendaftaran,
                        'kelas_tujuan' => $ppdb->kelas_tujuan ?? '-'
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync missing buku induk records for all students
     */
    public function syncBukuInduk($lembagaId)
    {
        try {
            $lembaga = Lembaga::findOrFail($lembagaId);
            
            // Get students without buku induk
            $studentsWithoutBukuInduk = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })->whereDoesntHave('bukuInduk')->get();

            $createdCount = 0;
            foreach ($studentsWithoutBukuInduk as $siswa) {
                Siswa::createBukuIndukForSiswa($siswa);
                $createdCount++;
            }

            return redirect()->route('lembaga.users.buku-induk.index', $lembagaId)
                ->with('success', "Berhasil membuat {$createdCount} buku induk siswa yang hilang.");

        } catch (\Exception $e) {
            return redirect()->route('lembaga.users.buku-induk.index', $lembagaId)
                ->with('error', 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage());
        }
    }

    /**
     * Ensure all students in lembaga have buku induk records
     */
    private function ensureAllStudentsHaveBukuInduk($lembagaId)
    {
        try {
            // Get students without buku induk
            $studentsWithoutBukuInduk = Siswa::whereHas('kelasRelation', function($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })->whereDoesntHave('bukuInduk')->get();

            // Create buku induk for students who don't have one
            foreach ($studentsWithoutBukuInduk as $siswa) {
                Siswa::createBukuIndukForSiswa($siswa);
            }

            if ($studentsWithoutBukuInduk->count() > 0) {
                \Log::info("Created buku induk for {$studentsWithoutBukuInduk->count()} students in lembaga {$lembagaId}");
            }
        } catch (\Exception $e) {
            \Log::error("Error ensuring buku induk records: " . $e->getMessage());
        }
    }
}
