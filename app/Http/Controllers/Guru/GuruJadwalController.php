<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use Carbon\Carbon;

class GuruJadwalController extends Controller
{
    protected CacheService $cache;

    public function __construct(CacheService $cache)
    {
        $this->middleware('auth');
        $this->middleware('guru');
        $this->cache = $cache;
    }

    /**
     * Display jadwal mengajar guru
     */
    public function index(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        // Get filter parameters
        $minggu = $request->get('minggu', Carbon::now()->format('Y-\WW'));
        $kelas = $request->get('kelas_id');
        
        $jadwalData = $this->getJadwalMingguIni($guru, $minggu, $kelas);
        $kelasAjar = $this->getKelasAjar($guru);
        $mataPelajaran = $this->getMataPelajaranGuru($guru);
        $jadwalSummary = $this->getJadwalSummary($guru, $minggu);
        
        return view('guru.jadwal.index', compact(
            'guru', 'jadwalData', 'kelasAjar', 'mataPelajaran', 
            'jadwalSummary', 'minggu', 'kelas'
        ));
    }

    /**
     * Display detail jadwal
     */
    public function show(Request $request, $id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda tidak memiliki akses sebagai guru.'
            ]);
        }

        $jadwal = $this->getJadwalDetail($id, $guru);
        
        if (!$jadwal) {
            return redirect()->route('guru.jadwal.index')->withErrors([
                'error' => 'Jadwal tidak ditemukan atau Anda tidak memiliki akses.'
            ]);
        }

        $siswaList = $this->getSiswaByKelas($jadwal->kelas_id);
        $riwayatKelas = $this->getRiwayatKelas($jadwal->kelas_id, $jadwal->mata_pelajaran_id, $guru->id);
        
        return view('guru.jadwal.detail', compact(
            'guru', 'jadwal', 'siswaList', 'riwayatKelas'
        ));
    }

    /**
     * Update jadwal status (reschedule, cancel, etc.)
     */
    public function updateStatus(Request $request, $id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:aktif,dibatalkan,ditunda,selesai',
            'keterangan' => 'nullable|string|max:500',
            'tanggal_pengganti' => 'nullable|date|after:today',
            'jam_pengganti' => 'nullable|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $jadwal = JadwalPelajaran::where('id', $id)
                ->where('guru_id', $guru->id)
                ->first();

            if (!$jadwal) {
                return response()->json(['error' => 'Jadwal tidak ditemukan atau Anda tidak memiliki akses'], 404);
            }

            $updateData = [
                'status' => $request->status,
                'keterangan' => $request->keterangan,
                'updated_at' => Carbon::now(),
            ];

            // If rescheduling, add replacement schedule
            if ($request->status === 'ditunda' && $request->tanggal_pengganti && $request->jam_pengganti) {
                $updateData['tanggal_pengganti'] = $request->tanggal_pengganti;
                $updateData['jam_pengganti'] = $request->jam_pengganti;
            }

            $jadwal->update($updateData);
            
            // Log the status change
            $this->logJadwalChange($jadwal, $request->status, $request->keterangan);
            
            // Clear cache
            $this->clearJadwalCache($guru);
            
            return response()->json([
                'success' => true,
                'message' => 'Status jadwal berhasil diperbarui',
                'jadwal' => $jadwal
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal memperbarui status jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark jadwal as completed with attendance
     */
    public function markCompleted(Request $request, $id)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'materi_ajar' => 'required|string|max:500',
            'metode_pembelajaran' => 'required|string|max:255',
            'catatan_kelas' => 'nullable|string|max:1000',
            'jumlah_hadir' => 'required|integer|min:0',
            'jumlah_tidak_hadir' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $jadwal = JadwalPelajaran::where('id', $id)
                ->where('guru_id', $guru->id)
                ->first();

            if (!$jadwal) {
                return response()->json(['error' => 'Jadwal tidak ditemukan atau Anda tidak memiliki akses'], 404);
            }

            $jadwal->update([
                'status' => 'selesai',
                'materi_ajar' => $request->materi_ajar,
                'metode_pembelajaran' => $request->metode_pembelajaran,
                'catatan_kelas' => $request->catatan_kelas,
                'jumlah_hadir' => $request->jumlah_hadir,
                'jumlah_tidak_hadir' => $request->jumlah_tidak_hadir,
                'tanggal_selesai' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            
            // Clear cache
            $this->clearJadwalCache($guru);
            
            return response()->json([
                'success' => true,
                'message' => 'Jadwal berhasil ditandai selesai',
                'jadwal' => $jadwal
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menandai jadwal selesai: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get jadwal for specific week
     */
    public function getJadwalMinggu(Request $request)
    {
        $guru = $this->getCurrentGuru();
        
        if (!$guru) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'minggu' => 'required|string', // Format: 2024-W01
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $jadwalData = $this->getJadwalMingguIni($guru, $request->minggu, $request->kelas_id);
        $jadwalSummary = $this->getJadwalSummary($guru, $request->minggu);

        return response()->json([
            'jadwal' => $jadwalData,
            'summary' => $jadwalSummary
        ]);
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

    private function getJadwalMingguIni(Guru $guru, string $minggu, $kelasId = null): array
    {
        // Parse week format (2024-W01) to get start and end dates
        list($year, $weekNumber) = explode('-W', $minggu);
        $startOfWeek = Carbon::createFromIsoDate($year, $weekNumber, 1)->startOfDay(); // Monday
        $endOfWeek = Carbon::createFromIsoDate($year, $weekNumber, 7)->endOfDay(); // Sunday

        $query = DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->whereBetween('jadwal_pelajaran.tanggal', [$startOfWeek, $endOfWeek])
            ->select(
                'jadwal_pelajaran.*',
                'kelas.nama_kelas',
                'kelas.tingkat',
                'mata_pelajaran.nama_pelajaran',
                'mata_pelajaran.kode_pelajaran'
            );

        if ($kelasId) {
            $query->where('jadwal_pelajaran.kelas_id', $kelasId);
        }

        $jadwalList = $query->orderBy('jadwal_pelajaran.tanggal')
            ->orderBy('jadwal_pelajaran.jam_mulai')
            ->get()
            ->toArray();

        // Group by day of week
        $jadwalGrouped = [];
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $jadwalGrouped[$i] = [
                'day' => $dayNames[$i],
                'date' => $date->format('Y-m-d'),
                'date_formatted' => $date->format('d M Y'),
                'jadwal' => []
            ];
        }

        foreach ($jadwalList as $jadwal) {
            $dayOfWeek = Carbon::parse($jadwal->tanggal)->dayOfWeek;
            $jadwalGrouped[$dayOfWeek]['jadwal'][] = $jadwal;
        }

        return $jadwalGrouped;
    }

    private function getJadwalDetail($id, Guru $guru)
    {
        return DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('mata_pelajaran', 'jadwal_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
            ->where('jadwal_pelajaran.id', $id)
            ->where('jadwal_pelajaran.guru_id', $guru->id)
            ->select(
                'jadwal_pelajaran.*',
                'kelas.nama_kelas',
                'kelas.tingkat',
                'mata_pelajaran.nama_pelajaran',
                'mata_pelajaran.kode_pelajaran'
            )
            ->first();
    }

    private function getSiswaByKelas(int $kelasId): array
    {
        return DB::table('siswas')
            ->where('kelas_id', $kelasId)
            ->where('status_aktif', true)
            ->select('id', 'nama', 'nisn', 'nis')
            ->orderBy('nama')
            ->get()
            ->toArray();
    }

    private function getRiwayatKelas(int $kelasId, int $mapelId, int $guruId): array
    {
        return DB::table('jadwal_pelajaran')
            ->where('kelas_id', $kelasId)
            ->where('mata_pelajaran_id', $mapelId)
            ->where('guru_id', $guruId)
            ->where('status', 'selesai')
            ->where('tanggal', '<=', Carbon::now())
            ->select(
                'id',
                'tanggal',
                'jam_mulai',
                'jam_selesai',
                'materi_ajar',
                'metode_pembelajaran',
                'jumlah_hadir',
                'jumlah_tidak_hadir',
                'catatan_kelas'
            )
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    private function getJadwalSummary(Guru $guru, string $minggu): array
    {
        // Parse week format
        list($year, $weekNumber) = explode('-W', $minggu);
        $startOfWeek = Carbon::createFromIsoDate($year, $weekNumber, 1)->startOfDay();
        $endOfWeek = Carbon::createFromIsoDate($year, $weekNumber, 7)->endOfDay();

        $summary = DB::table('jadwal_pelajaran')
            ->where('guru_id', $guru->id)
            ->whereBetween('tanggal', [$startOfWeek, $endOfWeek])
            ->selectRaw('
                COUNT(*) as total_jadwal,
                COUNT(CASE WHEN status = "aktif" THEN 1 END) as jadwal_aktif,
                COUNT(CASE WHEN status = "selesai" THEN 1 END) as jadwal_selesai,
                COUNT(CASE WHEN status = "dibatalkan" THEN 1 END) as jadwal_dibatalkan,
                COUNT(CASE WHEN status = "ditunda" THEN 1 END) as jadwal_ditunda,
                COUNT(DISTINCT kelas_id) as total_kelas,
                COUNT(DISTINCT mata_pelajaran_id) as total_mapel
            ')
            ->first();

        return [
            'total_jadwal' => $summary->total_jadwal ?? 0,
            'jadwal_aktif' => $summary->jadwal_aktif ?? 0,
            'jadwal_selesai' => $summary->jadwal_selesai ?? 0,
            'jadwal_dibatalkan' => $summary->jadwal_dibatalkan ?? 0,
            'jadwal_ditunda' => $summary->jadwal_ditunda ?? 0,
            'total_kelas' => $summary->total_kelas ?? 0,
            'total_mapel' => $summary->total_mapel ?? 0,
            'completion_rate' => $summary->total_jadwal > 0 ? 
                round(($summary->jadwal_selesai / $summary->total_jadwal) * 100, 2) : 0
        ];
    }

    private function logJadwalChange($jadwal, string $status, string $keterangan = null)
    {
        // Log jadwal status changes for audit trail
        DB::table('jadwal_logs')->insert([
            'jadwal_id' => $jadwal->id,
            'guru_id' => $jadwal->guru_id,
            'status_lama' => $jadwal->getOriginal('status'),
            'status_baru' => $status,
            'keterangan' => $keterangan,
            'created_at' => Carbon::now(),
        ]);
    }

    private function clearJadwalCache(Guru $guru)
    {
        // Clear related caches
        cache()->forget("guru_dashboard_{$guru->id}");
        cache()->forget("jadwal_summary_{$guru->id}");
        $this->cache->clearDashboardCache($guru->lembaga_id);
    }
}
