<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\KategoriNilai;
use Carbon\Carbon;

class GuruNilaiController extends Controller
{
    protected CacheService $cache;

    public function __construct(CacheService $cache)
    {
        $this->middleware('auth');
        $this->middleware('guru');
        $this->cache = $cache;
    }

    /**
     * Display nilai input interface
     */
    public function index(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $kelas = $this->getKelasAjar($guru);
        $mataPelajaran = $this->getMataPelajaranGuru($guru);
        $kategoriNilai = $this->getKategoriNilai();
        
        // Get filter parameters
        $selectedKelas = $request->get('kelas_id');
        $selectedMapel = $request->get('mata_pelajaran_id');
        $selectedKategori = $request->get('kategori_nilai_id');
        $semester = $request->get('semester', $this->getCurrentSemester());
        
        $siswaList = [];
        $nilaiData = [];
        
        if ($selectedKelas && $selectedMapel) {
            $siswaList = $this->getSiswaByKelas($selectedKelas);
            $nilaiData = $this->getNilaiDataInternal($selectedKelas, $selectedMapel, $selectedKategori, $semester);
        }
        
        return view('guru.nilai.index', compact(
            'guru', 'kelas', 'mataPelajaran', 'kategoriNilai',
            'selectedKelas', 'selectedMapel', 'selectedKategori', 'semester',
            'siswaList', 'nilaiData'
        ));
    }

    /**
     * Store or update nilai
     */
    public function store(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_nilai_id' => 'required|exists:kategori_nilai,id',
            'semester' => 'required|in:ganjil,genap',
            'nilai_data' => 'required|array',
            'nilai_data.*.siswa_id' => 'required|exists:siswas,id',
            'nilai_data.*.nilai' => 'required|numeric|min:0|max:100',
            'nilai_data.*.keterangan' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        // Verify guru has access to this class and subject
        if (!$this->verifyGuruAccess($guru, $request->kelas_id, $request->mata_pelajaran_id)) {
            return response()->json(['error' => 'Anda tidak memiliki akses untuk kelas atau mata pelajaran ini'], 403);
        }

        try {
            DB::beginTransaction();
            
            $savedCount = 0;
            $updatedCount = 0;
            $errors = [];
            
            foreach ($request->nilai_data as $nilaiItem) {
                try {
                    // Check if nilai already exists
                    $existingNilai = Nilai::where([
                        'siswa_id' => $nilaiItem['siswa_id'],
                        'mata_pelajaran_id' => $request->mata_pelajaran_id,
                        'kategori_nilai_id' => $request->kategori_nilai_id,
                        'semester' => $request->semester,
                        'kelas_id' => $request->kelas_id,
                    ])->first();

                    $nilaiData = [
                        'siswa_id' => $nilaiItem['siswa_id'],
                        'mata_pelajaran_id' => $request->mata_pelajaran_id,
                        'kategori_nilai_id' => $request->kategori_nilai_id,
                        'kelas_id' => $request->kelas_id,
                        'guru_id' => $guru->id,
                        'semester' => $request->semester,
                        'nilai' => $nilaiItem['nilai'],
                        'keterangan' => $nilaiItem['keterangan'] ?? null,
                        'tanggal_input' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];

                    if ($existingNilai) {
                        $existingNilai->update($nilaiData);
                        $updatedCount++;
                    } else {
                        $nilaiData['created_at'] = Carbon::now();
                        Nilai::create($nilaiData);
                        $savedCount++;
                    }

                    // Send notification to parent if configured
                    $this->sendParentNotification($nilaiItem['siswa_id'], $nilaiItem['nilai'], $request->mata_pelajaran_id);

                } catch (\Exception $e) {
                    $siswa = Siswa::find($nilaiItem['siswa_id']);
                    $errors[] = "Error untuk siswa {$siswa->nama}: " . $e->getMessage();
                }
            }
            
            DB::commit();
            
            // Clear related caches
            $this->clearNilaiCache($guru, $request->kelas_id);
            
            $message = "Berhasil menyimpan {$savedCount} nilai baru dan memperbarui {$updatedCount} nilai.";
            if (!empty($errors)) {
                $message .= " Namun ada beberapa error: " . implode(', ', $errors);
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'saved' => $savedCount,
                'updated' => $updatedCount,
                'errors' => $errors
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'error' => 'Gagal menyimpan nilai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get nilai data for specific filters via AJAX
     */
    public function getNilaiDataAjax(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_nilai_id' => 'nullable|exists:kategori_nilai,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify access
        if (!$this->verifyGuruAccess($guru, $request->kelas_id, $request->mata_pelajaran_id)) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $siswaList = $this->getSiswaByKelas($request->kelas_id);
        $nilaiData = $this->getNilaiDataInternal(
            $request->kelas_id,
            $request->mata_pelajaran_id,
            $request->kategori_nilai_id,
            $request->semester
        );

        return response()->json([
            'siswa' => $siswaList,
            'nilai' => $nilaiData,
            'statistics' => $this->getNilaiStatistics($request->kelas_id, $request->mata_pelajaran_id, $request->semester)
        ]);
    }

    /**
     * Import nilai from Excel/CSV
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_nilai_id' => 'required|exists:kategori_nilai,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $guru = $this->getCurrentGuru();
        
        if (!$this->verifyGuruAccess($guru, $request->kelas_id, $request->mata_pelajaran_id)) {
            return redirect()->back()->withErrors(['file' => 'Anda tidak memiliki akses untuk kelas atau mata pelajaran ini']);
        }

        try {
            // This would be implemented with Laravel Excel package
            // For now, return a placeholder response
            
            return redirect()->back()->with('success', 'Fitur import nilai akan segera tersedia');
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => 'Gagal mengimpor file: ' . $e->getMessage()]);
        }
    }

    /**
     * Export nilai to Excel
     */
    public function export(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        $validator = Validator::make($request->all(), [
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        if (!$this->verifyGuruAccess($guru, $request->kelas_id, $request->mata_pelajaran_id)) {
            return redirect()->back()->withErrors(['export' => 'Anda tidak memiliki akses untuk kelas atau mata pelajaran ini']);
        }

        try {
            // This would be implemented with Laravel Excel package
            // For now, return a placeholder response
            
            return redirect()->back()->with('success', 'Fitur export nilai akan segera tersedia');
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['export' => 'Gagal mengekspor data: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete nilai
     */
    public function destroy(Request $request, $id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $nilai = Nilai::findOrFail($id);
            
            // Verify guru owns this nilai
            if ($nilai->guru_id !== $guru->id) {
                return response()->json(['error' => 'Anda tidak memiliki akses untuk menghapus nilai ini'], 403);
            }

            $nilai->delete();
            
            // Clear cache
            $this->clearNilaiCache($guru, $nilai->kelas_id);
            
            return response()->json(['success' => true, 'message' => 'Nilai berhasil dihapus']);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menghapus nilai: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Helper methods
     */
    private function getCurrentGuru()
    {
        $user = auth()->user();
        return Guru::where('user_id', $user->id)->first();
    }

    private function getKelasAjar(Guru $guru): array
    {
        return DB::table('guru_kelas')
            ->join('kelas', 'guru_kelas.kelas_id', '=', 'kelas.id')
            ->where('guru_kelas.guru_id', $guru->id)
            ->where('kelas.status', true)
            ->select('kelas.id', 'kelas.nama_kelas', 'kelas.tingkat')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.nama_kelas')
            ->get()
            ->toArray();
    }

    private function getMataPelajaranGuru(Guru $guru): array
    {
        return DB::table('guru_mata_pelajaran')
            ->join('mata_pelajaran', 'guru_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('guru_mata_pelajaran.guru_id', $guru->id)
            ->where('mata_pelajaran.status', true)
            ->select('mata_pelajaran.id', 'mata_pelajaran.nama_pelajaran', 'mata_pelajaran.kode_pelajaran')
            ->orderBy('mata_pelajaran.nama_pelajaran')
            ->get()
            ->toArray();
    }

    private function getKategoriNilai(): array
    {
        return DB::table('kategori_nilai')
            ->where('status', true)
            ->select('id', 'nama_kategori', 'bobot', 'keterangan')
            ->orderBy('urutan')
            ->get()
            ->toArray();
    }

    private function getSiswaByKelas(int $kelasId): array
    {
        return Siswa::where('kelas_id', $kelasId)
            ->where('status_aktif', true)
            ->select('id', 'nama', 'nisn', 'nis')
            ->orderBy('nama')
            ->get()
            ->toArray();
    }

    private function getNilaiDataInternal(int $kelasId, int $mapelId, $kategoriId = null, string $semester = 'ganjil'): array
    {
        $query = DB::table('nilai')
            ->join('siswas', 'nilai.siswa_id', '=', 'siswas.id')
            ->join('kategori_nilai', 'nilai.kategori_nilai_id', '=', 'kategori_nilai.id')
            ->where('nilai.kelas_id', $kelasId)
            ->where('nilai.mata_pelajaran_id', $mapelId)
            ->where('nilai.semester', $semester)
            ->select(
                'nilai.*',
                'siswas.nama as nama_siswa',
                'siswas.nisn',
                'kategori_nilai.nama_kategori'
            );

        if ($kategoriId) {
            $query->where('nilai.kategori_nilai_id', $kategoriId);
        }

        return $query->orderBy('siswas.nama')
            ->orderBy('kategori_nilai.urutan')
            ->get()
            ->toArray();
    }

    private function getNilaiStatistics(int $kelasId, int $mapelId, string $semester): array
    {
        $stats = DB::table('nilai')
            ->where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('semester', $semester)
            ->selectRaw('
                COUNT(*) as total_nilai,
                AVG(nilai) as rata_rata,
                MIN(nilai) as nilai_terendah,
                MAX(nilai) as nilai_tertinggi,
                COUNT(CASE WHEN nilai >= 75 THEN 1 END) as tuntas,
                COUNT(CASE WHEN nilai < 75 THEN 1 END) as tidak_tuntas
            ')
            ->first();

        return [
            'total_nilai' => $stats->total_nilai ?? 0,
            'rata_rata' => $stats->rata_rata ? round($stats->rata_rata, 2) : 0,
            'nilai_terendah' => $stats->nilai_terendah ?? 0,
            'nilai_tertinggi' => $stats->nilai_tertinggi ?? 0,
            'tuntas' => $stats->tuntas ?? 0,
            'tidak_tuntas' => $stats->tidak_tuntas ?? 0,
            'persentase_ketuntasan' => $stats->total_nilai > 0 ? 
                round(($stats->tuntas / $stats->total_nilai) * 100, 2) : 0
        ];
    }

    private function verifyGuruAccess(Guru $guru, int $kelasId, int $mapelId): bool
    {
        $hasKelasAccess = DB::table('guru_kelas')
            ->where('guru_id', $guru->id)
            ->where('kelas_id', $kelasId)
            ->exists();

        $hasMapelAccess = DB::table('guru_mata_pelajaran')
            ->where('guru_id', $guru->id)
            ->where('mata_pelajaran_id', $mapelId)
            ->exists();

        return $hasKelasAccess && $hasMapelAccess;
    }

    private function sendParentNotification(int $siswaId, float $nilai, int $mapelId)
    {
        // This would be implemented based on your notification system
        // Could send SMS, email, or push notification to parents
        
        try {
            // Get parent contact info
            $siswa = Siswa::with('orangTua')->find($siswaId);
            $mapel = MataPelajaran::find($mapelId);
            
            if ($siswa && $siswa->orangTua && $mapel) {
                // Send notification logic here
                // Example: SMS, Email, or internal notification
            }
            
        } catch (\Exception $e) {
            // Log notification error but don't fail the nilai save
            \Log::warning("Failed to send parent notification for siswa {$siswaId}: " . $e->getMessage());
        }
    }

    private function clearNilaiCache(Guru $guru, int $kelasId)
    {
        // Clear related caches
        cache()->forget("guru_dashboard_{$guru->id}");
        cache()->forget("nilai_statistics_{$kelasId}");
        $this->cache->clearDashboardCache($guru->lembaga_id);
    }

    private function getCurrentSemester(): string
    {
        $month = Carbon::now()->month;
        return $month >= 7 ? 'ganjil' : 'genap';
    }
}
